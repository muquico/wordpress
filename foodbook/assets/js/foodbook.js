/*---------------------------------------------
Template name :  FoodBook
Version       :  2.7.3
Author        :  ThemeLooks
Author url    :  http://themelooks.com

NOTE:
------
Please DO NOT EDIT THIS JS, you may need to use "custom.js" file for writing your custom js.
We may release future updates so it will overwrite this file. it's better and safer to use "custom.js".

[Table of Content]

    01: SVG Image
    02: Top 50
----------------------------------------------*/
window.foodBookApp = window.foodBookApp || {};
(function ($) {
    "use strict";

    let i,
        m,
        a,
        admin,
        tips,
        LocationFinder = {};
    let conditionalTimeSelectBoxAjaxRequest = null;
    i = {
        catSlug: "",
        taxonomy: "",
        options: {
            is_poup: false,
        },
        currentPage: "",
        init: function () {
            let $this = this;

            $this.getProducts();
            $this.allGetItems();
            $this.getProductByPaginate();
            $this.getProductByCategories();
            $this.getProductByTaxonomy();
            $this.productSearch();
            $this.getProductOrderbyFilter();
            $this.getProductbyBranch();

            a.sendMail();

            if (foodbookobj.is_checkout) {
                $this.selectedBranchSetCheckout();
                $this.selectedZipCodeSetCheckout();
                $this.conditionalTimeSelectBox();
                $this.conditionalTimeSelectBoxOnDeliveryDate();
                //$this.holyDayCheck();
            }
            if (foodbookobj.show_extra_feature_in_single_product)
                a.addExtraFeatures();
            $this.handleLoctationNotificationUpdate();
        },
        getProducts: function () {
            let $this = this,
                $cat = $("[data-cat]").data("cat"),
                $col = $("[data-col]").data("col"),
                $layout = $("[data-layout]").data("layout"),
                $StorageBranchId = localStorage.getItem("fb_selected_branch"),
                $dataBranchId = $("[data-branchid]").data("branchid"),
                $getSelectedBranch = $(".fb-select-branch").val(),
                $getCat = $this.options.catSlug ? $this.options.catSlug : $cat,
                $branchID = $this.options.branchID
                    ? $this.options.branchID
                    : $getSelectedBranch;

            // If the branch id come from localStorage

            if (foodbookUpdateObj.is_multi_branch && $StorageBranchId) {
                $branchID = $StorageBranchId;
                $(".fb-select-branch").val($branchID);
            }

            // check is branch id come from popup
            if ($this.options.is_poup) {
                $branchID = $this.options.branchID
                    ? $this.options.branchID
                    : "";
            }
            // Is set branch id from shortcode
            if ($dataBranchId) {
                $branchID = $dataBranchId;
            }

            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "woo_products_view",
                    catSlug: $getCat,
                    taxonomy: $this.options.taxonomy,
                    filter_key: $this.options.filter_key,
                    col: $col,
                    layout: $layout,
                    branch_id: $branchID,
                    page: $this.options.page,
                },
                beforeSend: function () {
                    $(".foodbook-products").html(a.lodingMarkup());
                },
                success: function (res) {
                    $(".foodbook-products").append(res);
                    //

                    if ( $branchID ) {
                        $this.category_list_update($branchID);
                        $this.specialoffer_list_update($branchID);
                    }


                    a.lodingRemove();

                    a.productListReadMore();
                },
                complete: function () {
                    let t = $(
                            '[data-page-number="' + $this.options.page + '"]'
                        ),
                        n = t.next();

                    if (n.is(":visible") == false) {
                        n.addClass("pagi-show");
                    } else {
                        t.next(".pagi-item-dot").hide();
                    }
                    $(".active").prevAll().removeClass("pagi-hide");
                    $(".pagi-last-item.active").prev().hide();
                },
            });
        },
        getProductByPaginate: function () {
            let $this = this;

            $(document).on("click", "[data-page-number]", function (e) {
                e.preventDefault();

                let $v = $(this).data("page-number");
                $(this).addClass("active");

                $this.options = {
                    catSlug: $this.catSlug,
                    taxonomy: $this.taxonomy,
                    page: $v,
                };

                $this.getProducts();
            });
        },
        getProductByCategories: function () {
            let $this = this;

            $(document).on("change", '[name="fb_product_category"]', function () {
                let $v = $(this).val();

                $this.catSlug = $v;
                $this.taxonomy = "category";

                if ($v == "all") {
                    $this.catSlug = "";
                    $this.taxonomy = "";
                }

                $this.options = {
                    catSlug: $this.catSlug,
                    taxonomy: $this.taxonomy,
                    page: 1,
                };

                $this.getProducts();
            });
        },
        getProductByTaxonomy: function () {
            let $this = this;

            $(document).on("change", '[name="fb_product_specialoffer"]', function () {
                let $v = $(this).val();

                $this.catSlug = $v;
                $this.taxonomy = "specialoffer";

                $this.options = {
                    catSlug: $v,
                    taxonomy: $this.taxonomy,
                    page: 1,
                };

                $this.getProducts();
            });
        },
        getProductOrderbyFilter: function () {
            let $this = this;

            $('[name="orderby"]').on("change", function () {
                let $v = $(this).val();

                $this.options = {
                    catSlug: $this.catSlug,
                    taxonomy: $this.taxonomy,
                    filter_key: $v,
                    page: 1,
                };

                $this.getProducts();
            });
        },
        getProductbyBranch: function () {
            let $this = this;

            $(".get_product_by_branch").on("change", function () {
                let $v = $(this).val();
                localStorage.setItem("fb_selected_branch", $v);

                let branchId = $(this).val();
                let branchLocation = $(this).find("option:selected").text();
                LocationFinder.updateBranchInfromationInCookie(
                    branchLocation,
                    branchId
                );
                $this.options = {
                    branchID: $v,
                    is_poup: true,
                    page: 1,
                };

                $this.getProducts();
                $this.category_list_update($v);
                $this.specialoffer_list_update($v);

                $(".fb-select-branch").val($v);
            });
        },
        category_list_update: function ($branch) {

            let $categoryListWrap = $(".fb_product_category_list");
            
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "foodbook_category_update_by_branch",
                    branch: $branch,
                    security: foodbookobj.ajaxSecurity
                },
                beforeSend: function () {
                    //$categoryListWrap.html(a.lodingMarkup());
                },
                success: function (res) {
                    $categoryListWrap.html(res);
                },
            });
        },
        specialoffer_list_update: function ($branch) {

            let $offerCategory = $(".fb_offer_category_list");

            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "foodbook_specialoffer_update_by_branch",
                    branch: $branch,
                    security: foodbookobj.ajaxSecurity
                },
                beforeSend: function () {
                   // $offerCategory.html(a.lodingMarkup());
                },
                success: function (res) {
                    $offerCategory.html(res);
                },
            });
        },
        allGetItems: function () {
            let $this = this;

            $(document).on("click", ".all_items", function () {
                $this.catSlug = "";
                $this.taxonomy = "";

                $this.options = {
                    catSlug: $this.catSlug,
                    taxonomy: $this.taxonomy,
                    page: 1,
                };

                $this.getProducts();

                $(".fb_custom_checkbox input").removeAttr("checked");
            });
        },
        productSearch: function () {
            let $this = this,
                $layout = $("[data-layout]").data("layout");

            $(document).on("keyup", "#fb_search", function (e) {
                e.preventDefault();

                let branchId = localStorage.getItem("fb_selected_branch");

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "woo_search_product",
                        keyword: $(this).val(),
                        layout: $layout,
                        branch: branchId,
                        security: foodbookobj.ajaxSecurity
                    },
                    beforeSend: function () {
                        $(".foodbook-products").html(a.lodingMarkup());
                    },
                    success: function (res) {
                        if (res.length) {
                            $(".foodbook-products").html(res);
                        } else {
                            $this.getProducts();
                        }

                        a.lodingRemove();
                        a.productListReadMore();
                    },
                });
            });
        },
        conditionalTimeSelectBox: function () {
            $(".fb-delivery-time-loading-animation").remove();
            if (conditionalTimeSelectBoxAjaxRequest) {
                conditionalTimeSelectBoxAjaxRequest.abort();
            }
            let that = this,
                getDate = "",
                branchId = localStorage.getItem("fb_selected_branch"),
                $deliveryTime = $("#fb_delivery_time"),
                $loadingDiv = $(
                    '<div  class="fb-delivery-time-loading-animation" style="width:100%;min-width:100%;max-width:100%;"></div>'
                );
            $loadingDiv
                .css({
                    width: $deliveryTime.outerWidth(),
                    height: $deliveryTime.outerHeight(),
                })
                .hide();
            // get delivery time Slot list on window load
            conditionalTimeSelectBoxAjaxRequest = $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "order_time_lists_action",
                    date: getDate,
                    branchid: branchId,
                    security: foodbookobj.ajaxSecurity
                },
                beforeSend: function () {
                    $loadingDiv.remove(); //remove previously added loading div
                    $deliveryTime.after($loadingDiv);
                    $loadingDiv.show();
                    $deliveryTime.prop("disabled", true);
                    $("#fb_delivery_time").hide();
                    // $deliveryTime.fadeOut('fast');
                },
                success: function (res) {
                    $("#fb_delivery_time").html(res);
                    that.holyDayCheck(getDate);
                },
                complete: function () {
                    $loadingDiv.remove();
                    $deliveryTime.prop("disabled", false);
                    $("#fb_delivery_time").show();
                },
            });
        },
        conditionalTimeSelectBoxOnDeliveryDate: function () {
            let that = this;
            let currentAjaxRequest = null;
            // If Pre order active and current date off
            if (!$('[value="todayDelivery"]').is(":visible")) {
                let sdd = $('[name="fb_delivery_schedule_options"]'),
                    dd = $('[name="fb_delivery_date"]');
                if (sdd.is(":checked") && dd.val() == "") {
                    $(".fb-delivery-time-wrapper").fadeOut();
                }
            }

            // get delivery time Slot list On click delivery date
            $("#fb_delivery_date").on("change", function (e) {
                e.preventDefault();

                if (currentAjaxRequest) {
                    currentAjaxRequest.abort();
                }

                let getDate = $(this).val(),
                    branchId = localStorage.getItem("fb_selected_branch"),
                    $deliveryTime = $("#fb_delivery_time"),
                    $loadingDiv = $(
                        '<div  class="fb-delivery-time-loading-animation" style="width:100%;min-width:100%;max-width:100%;"></div>'
                    );

                if (
                    getDate != "" &&
                    $('[name="fb_delivery_schedule_options"]').is(":checked")
                ) {
                    $(".fb-delivery-time-wrapper").fadeIn();
                }
                // Add the loading div after fb_delivery_time and set its size
                $loadingDiv
                    .css({
                        width: $deliveryTime.outerWidth(),
                        height: $deliveryTime.outerHeight(),
                    })
                    .hide();
                // Ajax Call
                // Show the loading div and hide fb_delivery_time
                $loadingDiv.remove(); //remove previously added loading div
                $deliveryTime.after($loadingDiv);
                $loadingDiv.show();
                $deliveryTime.prop("disabled", true);
                $deliveryTime.hide();

                // Ajax Call
                currentAjaxRequest = $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "order_time_lists_action",
                        date: getDate,
                        branchid: branchId,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $("#fb_delivery_time").html(res);
                        that.holyDayCheck(getDate);
                    },
                    complete: function () {
                        $loadingDiv.remove();
                        $deliveryTime.prop("disabled", false);
                        $deliveryTime.show();
                    },
                });
            });
        },
        checkoutPageTimeSlotTimeCheck: function (holyDay) {
            if (
                foodbookobj.is_checkout_delivery_option != "yes" ||
                foodbookobj.is_checkout_delivery_time_switch != "yes"
            ) {
                return;
            }

            let timeOption = $('[name="fb_delivery_time"] option'),
                $checkModal = $(document).find(
                    ".fb-show-availability-check-modal"
                ),
                $availabilityStatus = $(document).find(
                    ".d_availability_status"
                ),
                $AbilityStatus = localStorage.getItem("fbAbilityStatus"),
                $infoMagAppend = $(".fb-delivery-time-wrapper"),
                $infoMag = $(".fb-info-msg");

            // Time length check
            if (timeOption.length > 0 && !holyDay) {
                $checkModal.fadeIn("slow");
                $availabilityStatus.fadeIn("slow");
                $infoMag.remove();
            } else {
                let $msg;
                $infoMag.remove();
                $checkModal.fadeOut("slow");
                $availabilityStatus.fadeOut("slow");
                if ($("#fb_pickup_branch").val() != "") {
                    $msg = foodbookobj.get_text.closing_time_msg;
                } else {
                    $msg = foodbookobj.get_text.branch_select_msg;
                }

                $infoMagAppend.append(
                    '<div class="fb-info-msg"><p>' + $msg + "</p></div>"
                );
            }
        },
        holyDayCheck: function (getData = "") {
            let $that = this,
                getBranchId = localStorage.getItem("fb_selected_branch");

            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "holy_day_check_action",
                    date: getData,
                    branch_id: getBranchId,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $that.checkoutPageTimeSlotTimeCheck(res);
                },
            });
        },
        selectedBranchSetCheckout: function () {
            let selectedBranch = localStorage.getItem("fb_selected_branch");
            $("#fb_pickup_branch").val(selectedBranch);
        },
        selectedZipCodeSetCheckout: function () {
            const match = document.cookie.match(/(^| )zipcode=([^;]+)/);
            const zipcode = match ? decodeURIComponent(match[2]) : null;

            if (zipcode) {
                // Select the input element with the corresponding value
                const inputElement = document.querySelector(
                    `input.fb-availability-check[value="${zipcode}"]`
                );

                if (inputElement) {
                    // Set the input element as selected
                    inputElement.checked = true;
                    $(
                        `input.fb-availability-check[value="${zipcode}"]`
                    ).addClass("fb-availability-check");
                    $(`input.fb-availability-check[value="${zipcode}"]`)
                        .parent()
                        .addClass("active");
                }
            }
        },
        deliveryTimeSlotStatusEvent: function () {
            // Onload event
            let $that = this;

            // Onchange event
            $('[name="fb_delivery_time"]').on("change", function () {
                $that.deliveryTimeSlotStatus($(this).val());
            });
        },
        deliveryTimeSlotStatus: function ($val) {
            let $index = $val.indexOf("no"),
                $availabilityChecker = $(
                    ".fb-checkout-availability-checker-wrapper"
                );

            if ($index != -1) {
                $availabilityChecker.hide();
            } else {
                $availabilityChecker.show();
            }
        },
        handleLoctationNotificationUpdate: function () {
            $(document.body).on(
                "click",
                ".fb_self_pickup_info  [name='fb_delivery_options']",
                function (e) {
                    // var deliveryTypeText = $(this).val();
                    var deliveryTypeText = $(
                        ".fb_self_pickup_info [name='fb_delivery_options']:checked"
                    )
                        .closest("label")
                        .find(".fb_label_title")
                        .text();

                    LocationFinder.updateDeliveryTypeTextInCookie(
                        deliveryTypeText
                    );
                }
            );
            $(document.body).on(
                "click",
                ".fb_self_pickup_info .fb-availability-check",
                function (e) {
                    // Get the text of the active label's span inside the zip-codes container
                    var zipCodeText = $(this)
                        .closest("label")
                        .find("span")
                        .text();
                    LocationFinder.updateZipCodeInCookie(zipCodeText);
                }
            );
            $(document.body).on(
                "click",
                ".fb_popup_modal .fb-availability-check",
                function (e) {
                    var zipCodeText = $(this)
                        .closest("label")
                        .find("span")
                        .text();
                    LocationFinder.updateZipCodeInCookie(zipCodeText);
                }
            );
            $(document.body).on(
                "click",
                ".fb_modal_location [name='fb_delivery_options']",
                function (e) {
                    var deliveryTypeText = $(this)
                        .closest("label")
                        .find(".fb_label_title")
                        .text()
                        .trim();

                    $(".fb-availability-check").prop("checked", false);
                    // Remove 'active' class from all parent labels
                    $(".fb-availability-check")
                        .closest("label")
                        .removeClass("active");

                    LocationFinder.updateDeliveryTypeTextInCookie(
                        deliveryTypeText
                    );
                }
            );
        },
    };

    //
    m = {
        cartBackBtn: false,
        openModal: false,
        isCartModal: false,
        productId: "",
        isVerifiedOwner: "",

        init: function () {
            let $this = this;

            $this.fbClosePopup();
            $this.modalOpen();
            $this.addToCart();
            $this.addSimpleProductToCart();
            $this.cartTemplate();
            $this.checkoutLoginRegisterTemplate();
            $this.placeOrder();
            $this.login();
            $this.register();
            $this.addCouponcode();
            $this.removeCouponcode();
            $this.shippingMethod();
            $this.cartBack();
            $this.cartCountBtn();
            $this.reviewBack();
            $this.cartQuantityPlusMinusEvent();
            //
            if (foodbookobj.is_enable_reviews == "yes") {
                $this.productReview();
            }

            $this.responsiveSidebarShow();
            //
            a.quantityPlusMinusEvent();
            $this.variationProduct();
        },
        cartCountBtn: function () {
            let $this = this;

            $(document).on("click", ".fb_cart_count_btn", function (e) {
                $(".fb_popup_modal").remove();
                e.preventDefault();

                if (!$this.isCartModal) {
                    $this.isCartModal = true;

                    // check is Modal already open
                    if (!$this.openModal) {
                        $this.modalTemplate();
                        $this.fbOpenPopUp();
                    }

                    // Hide product info modal
                    $(".step-product-info").hide();
                    //
                    $(".step-reviews").hide();
                    // Show cart modal
                    $this.getCartItems();
                    // Active Tab
                    a.tabDeactive();
                    a.tabActive(".fb_viewcart_tab");

                    let $productTab = $(".fb_product_tab");
                    $productTab.hide();
                    $productTab.next().hide();
                }
            });
        },
        modalOpen: function () {
            let $this = this;

            $(document).on("click", ".fb_order_cart_button", function (e) {
                if ($(this).prop("disabled")) {
                    e.preventDefault();
                }

                e.preventDefault();

                $this.openModal = true;

                let $productId = $(this).data("pid");

                $this.productId = $productId;

                $("#fb_popup_modal").remove();

                $this.getProductInfo();

                // Modal
                $this.modalTemplate();
                //
                $this.fbOpenPopUp();
            });
        },
        modalTemplate: function () {
            // Modal wrapper
            let modalTemp = wp.template("fb_modal_wrapper");
            let modal = modalTemp();

            $("body").append(modal);

            // Modal steps
            let stepsTemp = wp.template("fb_modal_steps");
            let step = stepsTemp();

            $(".fb_steps_wrapper .fb_steps_list").remove();
            $(".fb_steps_wrapper").append(step);
        },
        cartTemplate: function () {
            let $this = this;

            $(document).on("click", ".remove_cart_item", function (e) {
                e.preventDefault();

                let current_qty = parseInt($(this).attr("data-quantity"));
                let id = $(this).attr("data-product_id");

                let cat_item_key = $(this).attr("data-cart_item_key");
                $(".remove_cart_item")
                    .css("pointer-events", "none")
                    .fadeTo("fast", 0.3);
                $(".fb_minus2")
                    .css("pointer-events", "none")
                    .fadeTo("fast", 0.3);
                $(".fb_plus2")
                    .css("pointer-events", "none")
                    .fadeTo("fast", 0.3);
                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "woo_cart_item_remove",
                        cart_item_key: cat_item_key,
                    },
                    success: function (res) {
                        $(".step-cart").remove();
                        $this.getCartItems();
                        $this.cartCount();
                    },
                }).always(function () {
                    $(".remove_cart_item")
                        .css("pointer-events", "auto")
                        .fadeTo("fast", 1);
                    $(".fb_minus2")
                        .css("pointer-events", "auto")
                        .fadeTo("fast", 1);
                    $(".fb_plus2")
                        .css("pointer-events", "auto")
                        .fadeTo("fast", 1);
                });
            });
        },
        checkoutLoginRegisterTemplate: function () {
            let $this = this;

            $(document).on("click", ".fb_checkout_order", function (e) {
                e.preventDefault();

                $(".step-cart").hide();

                if (foodbookobj.is_login) {
                    // Modal checkout
                    let data = $this.checkout();
                } else {
                    // Modal Login/Register
                    let temp = wp.template("fb_loginreg");
                    let t = temp();

                    $(".fb_steps_wrapper").append(t);

                    // Active Tab
                    a.tabDeactive();
                    a.tabActive(".fb_logreg_tab");

                    // login form tab
                    $this.fbMultiform();
                }
            });
        },
        fbMultiform: function () {
            let multiForm = $(".fb_multiform");
            if (multiForm.length) {
                let multiSelector = multiForm.find(
                        ".fb_form_selector_list .fb_single_form_selector input[type=radio]"
                    ),
                    forms = multiForm.find(".fb_single_form");

                multiSelector.on("click", function () {
                    let form = $(this).data("form");
                    forms.each(function () {
                        if ($(this).hasClass(form)) {
                            $(this).fadeIn().addClass("show");
                        } else {
                            $(this).hide().removeClass("show");
                        }
                    });
                });
            }
        },
        shippingMethod: function () {
            $(document).on("change", '[name="shipping_method"]', function () {
                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "woo_set_shipping_methods",
                        method: $(this).val(),
                    },
                    success: function (res) {
                        $.ajax({
                            post: "post",
                            url: foodbookobj.ajaxurl,
                            data: {
                                action: "woo_get_checkout_data",
                            },
                            dataType: 'json',
                            success: function (res) {
                                let temp = wp.template("fb_billing_summary");
                                let t = temp(res.data);

                                $(".fb-billing-summary").html(t);
                            },
                        });
                    },
                });
            });
        },
        placeOrder: function () {
            let $this = this;

            $(document).on("submit", "#fb_place_order", function (e) {
                e.preventDefault();
                $this.createOrder();
            });
        },
        fbOpenPopUp: function () {
            let $target = $("#fb_popup_modal");

            if (!$target.length) {
                return false;
            }

            $target.fadeIn();
            $target.addClass("open");

            $(document.body).addClass("fbPopupModal-opened ");
        },
        fbClosePopup: function () {
            let $this = this;

            function removePopup() {
                let $target = $("#fb_popup_modal");

                $target.fadeOut(300, function () {
                    $(this).remove();

                    // Reset the value
                    $this.productId = "";
                    $this.isVerifiedOwner = "";
                    $this.openModal = false;
                    $this.isCartModal = false;
                });

                $(document.body).removeClass("fbPopupModal-opened");
            }

            $(document).on("click", ".fb_close_modal_btn", function (e) {
                e.preventDefault();
                removePopup();
            });

            $(document).on("click", "#fb_popup_modal", function (e) {
                let isShow = e.target === e.currentTarget;

                if (isShow) {
                    removePopup();
                }
            });

            $(document).on("keydown", function (e) {
                if (e.key === "Escape") {
                    removePopup();
                }
            });
        },
        getProductInfo: function () {
            let $this = this;
            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "woo_product_byid",
                    product_id: $this.productId,
                },

                success: function (res) {
                    let data = JSON.parse(res);
                    
                    $this.isVerifiedOwner = data.verified_owner;

                    let temp = wp.template("fb_product_content");
                    let t = temp(data);

                    $(".fb_steps_content.step-product-info").remove();
                    $(".fb_steps_wrapper").append(t);

                    // Remove Thousands Separator
                    a.removeThousandsSeparator("item-price");

                    $this.variationProduct();
                    a.addExtraFeatures();

                    a.lodingRemove();

                    // Flying cart init
                    if (data.type != "grouped" && data.type != "external") {
                        a.flyingCart();
                    }

                    // product gallery slider init
                    $("#carousel").flexslider({
                        animation: "slide",
                        controlNav: false,
                        animationLoop: false,
                        slideshow: false,
                        itemWidth: 60,
                        itemMargin: 5,
                        asNavFor: "#slider",
                    });

                    $("#slider").flexslider({
                        animation: "slide",
                        controlNav: false,
                        directionNav: false,
                        animationLoop: false,
                        slideshow: false,
                        sync: "#carousel",
                    });
                    // disabled cart button when product outofstock
                    if ( data.stock_status == 'outofstock' ) {
                        $(".fb_add_to_cart_ajax")
                            .attr("disabled", true)
                            .fadeTo("fast", 0.3);
                    }

                },
            });
        },
        productReview: function () {
            let $this = this;

            $(document).on("click", ".fb-product-review", function () {
                $this.getReviewAjax();

                // Hide product content modal
                $(".step-product-info").hide();
            });
        },
        reviewBack: function () {
            $(document).on("click", ".review-back", function () {
                // remove reviews modal
                $(".step-reviews").remove();
                // Show product content modal
                $(".step-product-info").fadeIn();
            });
        },
        getReviewAjax: function () {
            let $this = this,
                $productId = $this.productId;
            //
            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "woo_product_reviews_byid",
                    product_id: $productId,
                },
                beforeSend: function () {
                    // Preloader
                    $(".fb_steps_wrapper").append(a.lodingMarkup());
                },
                success: function (res) {
                    // reset previous reviews modal
                    $(".step-reviews").remove();

                    // load review modal content pass reviews data and product id
                    let temp = wp.template("fb_modal_reviews");
                    let t = temp({
                        data: res,
                        id: $productId,
                        isVerifiedOwner: $this.isVerifiedOwner,
                    });
                    $(".fb_steps_wrapper").append(t);

                    // Preloader remove
                    a.lodingRemove();

                    // init reviews submit event func
                    $this.submitReview();
                },
            });

            return false;
        },
        submitReview: function () {
            let $thisObj = this;

            /// Rating active and assign value
            $("[data-rating]").on("click", function (e) {
                e.preventDefault();

                let $this = $(this);
                $this.addClass("active");
                $this.parent().parent().addClass("selected");
                $('[name="rating"]').val($this.data("rating"));
            });

            // Review comments form submit
            $("#commentform").on("submit", function (e) {
                e.preventDefault();

                let $url = $(this).attr("action"),
                    formdata = $(this).serialize();

                $.ajax({
                    type: "post",
                    url: $url,
                    data: formdata,
                    error: function (XMLHttpRequest, textStatus, errorThrown) {
                        let $selector = $(".fb-review-submit-message");

                        if (textStatus == "error") {
                            $selector.html(
                                '<p class="fb-alert fb-alert-warning">' +
                                    foodbookobj.get_text.review_failed_alert +
                                    "</p>"
                            );
                        }
                    },
                    success: function (data, textStatus) {
                        let $selector = $(".fb-review-submit-message");
                        if (textStatus == "success") {
                            $selector.html(
                                '<p class="fb-alert fb-alert-success">' +
                                    foodbookobj.get_text.review_success_alert +
                                    "</p>"
                            );
                            $thisObj.getReviewAjax();
                        } else {
                            $selector.html(
                                '<p class="fb-alert fb-alert-warning">' +
                                    foodbookobj.get_text.review_failed_alert +
                                    "</p>"
                            );
                        }
                    },
                });

                return false;
            });
        },
        variationProduct: function () {
            console.log('[FoodBook Init] variationProduct() called');

            // on Change
            $(document).on("change", ".fb-product-attribute", function () {
                console.log('[FoodBook Event] .fb-product-attribute change triggered');

                let $t = $(this),
                    $checkedAttr = $t
                        .closest(".fb_list_unstyled")
                        .find("input:checked"),
                    $attrName = [];

                //
                $.each($checkedAttr, function (i, item) {
                    $attrName.push([
                        $(item).data("name-attr"),
                        $(item).data("attr-slug"),
                    ]);
                });

                a.cartButtonDisabledOnRequiredOptions();

                console.log('[FoodBook AJAX] Making request with attributes:', $attrName);
                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "woo_get_variation_data",
                        attribute: $attrName,
                        pid: $('[name="product_id"]').val(),
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        console.log('[FoodBook AJAX] beforeSend - disabling cart button');
                        $(".fb_add_to_cart_ajax")
                            .attr("disabled", true)
                            .fadeTo("fast", 0.3);
                    },
                    success: function (res) {
                        if (!res || !res.data || !res.data.variation_id) {
                            return;
                        }

                        $('[name="variation_id"]').val(res.data.variation_id);
                        $(".fb_total_Price")
                            .attr("data-item-price", res.data.display_price)
                            .html(res.data.price_html);
                        $(".fb-variable-price").html("");
                        $t.parent()
                            .parent()
                            .parent()
                            .find(".fb-variable-price")
                            .html(res.data.price_html);
                        $(".product-extra-options:checked").click();
                    }
                }).always(function () {
                    $(".fb_add_to_cart_ajax")
                        .attr("disabled", false)
                        .fadeTo("fast", 1);
                });
            });
            $(document).on(
                "change",
                ".variations .fb-product-attribute",
                function () {
                    console.log('[FoodBook Event] .variations .fb-product-attribute change triggered');

                    let $t = $(this),
                        $attrName = [];

                    // Loop through all select elements with the class fb-product-attribute
                    $(".variations .fb-product-attribute").each(function () {
                        let $select = $(this),
                            selectedValue = $select.val(),
                            attributeName = $select.data("attribute_name");

                        // Only push to array if a valid option is selected (not empty)
                        if (selectedValue) {
                            $attrName.push([attributeName, selectedValue]);
                        }
                    });

                    a.cartButtonDisabledOnRequiredOptions();

                    console.log('[FoodBook AJAX 2] Making request with attributes:', $attrName);
                    $.ajax({
                        type: "post",
                        url: foodbookobj.ajaxurl,
                        data: {
                            action: "woo_get_variation_data",
                            attribute: $attrName,
                            pid: $('[name="product_id"]').val(),
                        },
                        dataType: 'json',
                        success: function (res) {
                            console.log('[FoodBook AJAX 2 Success]', {response: res, hasData: res?.data, hasVariationId: res?.data?.variation_id});

                            if (!res || !res.data || !res.data.variation_id) {
                                console.warn('[FoodBook] Variation data not available for selected attributes.', res);
                                return;
                            }

                            console.log('[FoodBook 2 Update] Setting variation_id to:', res.data.variation_id);
                            $('[name="variation_id"]').val(
                                res.data.variation_id
                            );
                            $(".fb_total_Price")
                                .attr("data-item-price", res.data.display_price)
                                .html(res.data.price_html);
                            $(".fb-variable-price").html("");
                            $t.closest(".fb_list_unstyled")
                                .find(".fb-variable-price")
                                .html(res.data.price_html);
                            $(".product-extra-options:checked").click();
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('[FoodBook AJAX 2 Error]', {status: jqXHR.status, textStatus: textStatus, error: errorThrown, response: jqXHR.responseText});
                        }
                    });
                }
            );

            console.log('[FoodBook Check] Looking for checked .fb-product-attribute elements');
            let checkedCount = $(".fb-product-attribute:checked").length;
            console.log('[FoodBook Check] Found', checkedCount, 'checked attributes');

            //
            $(".fb-product-attribute:checked").each(function (i, item) {
                console.log('[FoodBook Trigger] Triggering change event on element', i);
                $(item).trigger("change");
            });
        },
        addToCart: function () {
            let $thisObj = this;

            $(document).on(
                "submit",
                "#fbs_single_add_to_cart_button",
                function (e) {
                    e.preventDefault();
                    let $thisbutton = $(this);
                    // if multi branch Check branch seclection
                    if (foodbookobj.is_multi_branch) {
                        let branchId =
                            localStorage.getItem("fb_selected_branch");
                        if (!branchId) {
                            alert(
                                foodbookobj.get_text
                                    .addcart_ranch_select_alert_msg
                            );
                            return false;
                        }
                    }

                    let getGroup = $("[data-extra-group]").data("extra-group");

                    //
                    let getAttributes = {};

                    $("[data-product-attribute]").each(function () {
                        let t = $(this).data("product-attribute"),
                            v = $('[name="' + t + '"]:checked').val();

                        getAttributes[t] = v;
                    });

                    //
                    let extraoptions = $(this).find(
                        ".product-extra-options:checked"
                    );

                    let options = [],
                        formattedOptions = [];

                    extraoptions.each(function () {
                        let $this = $(this);
                        options.push($this.val());
                        formattedOptions.push($this.data("formatted-price"));
                    });
                    //
                    let getRequiredStatus = $(this).find(
                            '[name="items_required_status[]"]'
                        ),
                        requiredStatus = [];

                    getRequiredStatus.each(function () {
                        requiredStatus.push($(this).val());
                    });

                    //
                    let $this = $(this),
                        product_qty =
                            $this.find("input[name=fb_quantity]").val() || 1,
                        product_id =
                            $this.find("input[name=product_id]").val() || "",
                        variation_id =
                            $this.find("input[name=variation_id]").val() || 0,
                        product_sku =
                            $this.find("input[name=product_sku]").val() || "",
                        extra_options = options,
                        instructions =
                            $this.find("[name=item_instructions]").val() || "";

                    //
                    let data = {
                        action: "woo_fb_ajax_add_to_cart",
                        product_id: product_id,
                        product_sku: product_sku,
                        quantity: product_qty,
                        variation_id: variation_id,
                        instructions: instructions,
                        extra_options: extra_options,
                        required_status: requiredStatus,
                        extra_formatted_options: formattedOptions,
                        attributes: getAttributes,
                    };

                    $.ajax({
                        type: "post",
                        url: foodbookobj.ajaxurl,
                        data: data,
                        dataType: 'json',
                        success: function (response) {
                            if (
                                response.status == false &&
                                response.product_url
                            ) {
                                let data = {
                                    text: response.status_msg,
                                    alert: "alert-warning",
                                };

                                a.alert(data);
                            } else {
                                $(document.body)
                                    .trigger("added_to_cart", [
                                        response.fragments,
                                        response.cart_hash,
                                        $thisbutton,
                                    ])
                                    .trigger("wc_fragment_refresh");
                                if (
                                    "isPOSRequest" in foodbookobj &&
                                    foodbookobj.isPOSRequest == true
                                ) {
                                    $(".fb_close_modal_btn").click();
                                    return;
                                } else {
                                    // Hide product info modal
                                    $(".step-product-info").hide();

                                    // cart modal open status
                                    if (
                                        $("#fb_popup_modal").length > 0 &&
                                        $("#fb_popup_modal").hasClass("open")
                                    )
                                        $thisObj.isCartModal = true;
                                    // Show cart modal
                                    $thisObj.getCartItems();
                                    // Active Tab
                                    a.tabDeactive();
                                    a.tabActive(".fb_viewcart_tab");

                                    // cart count
                                    $thisObj.cartCount();
                                }
                            }
                        },
                    });

                    //return false;
                }
            );
        },
        /* for use in pos */
        addSimpleProductToCart: function () {
            //to add product without any extrafeature /group /variation

            let $thisObj = this;

            $(document).on(
                "click",
                ".fb_order_cart_button_simple",
                function (e) {
                    e.preventDefault();
                    let $thisbutton = $(this);
                    var product_id = $(this).data("pid");

                    // if multi branch Check branch seclection
                    if (foodbookobj.is_multi_branch) {
                        let branchId =
                            localStorage.getItem("fb_selected_branch");
                        if (!branchId) {
                            alert(
                                foodbookobj.get_text
                                    .addcart_ranch_select_alert_msg
                            );
                            return false;
                        }
                    }

                    //
                    let data = {
                        action: "woo_fb_ajax_add_to_cart",
                        product_id: product_id,
                        quantity: 1,
                    };

                    $.ajax({
                        type: "post",
                        url: foodbookobj.ajaxurl,
                        data: data,
                        success: function (response) {
                            if (
                                response.status == false &&
                                response.product_url
                            ) {
                                let data = {
                                    text: response.status_msg,
                                    alert: "alert-warning",
                                };

                                a.alert(data);
                            } else {
                                $(document.body)
                                    .trigger("added_to_cart", [
                                        response.fragments,
                                        response.cart_hash,
                                        $thisbutton,
                                    ])
                                    .trigger("wc_fragment_refresh");
                                $thisObj.getCartItems();
                                a.tabDeactive();
                                return;
                                // a.flyingCartForSimpleProduct();
                                // Hide product info modal
                                $(".step-product-info").hide();

                                // cart modal open status
                                $thisObj.isCartModal = true;
                                // Show cart modal
                                $thisObj.getCartItems();
                                // Active Tab
                                a.tabDeactive();
                                a.tabActive(".fb_viewcart_tab");

                                // cart count
                                $thisObj.cartCount();
                            }
                        },
                    });

                    //return false;
                }
            );
        },
        /* for use in pos ends */
        getCartItems: function () {
            let $this = this;

            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "woo_cart_items",
                },
                dataType: 'json',
                beforeSend: function () {
                    $(".fb_steps_wrapper .fb-loading").remove();
                    $(".fb_steps_wrapper").append(a.lodingMarkup());
                },
                success: function (res) {
                    if (
                        "isPOSRequest" in foodbookobj &&
                        foodbookobj.isPOSRequest == true
                    ) {
                        $(".fb_close_modal_btn").click();
                        return;
                    }
                    // Modal product info content
                    let temp = wp.template("fb_cart_items"),
                        t = temp(res.data);

                    // Active Tab
                    a.tabDeactive();
                    a.tabActive(".fb_viewcart_tab");

                    if (
                        $("#fb_popup_modal").length > 0 &&
                        $("#fb_popup_modal").hasClass("open")
                    )
                        $this.isCartModal = true;

                    $(".fb_steps_wrapper .fb_steps_content").remove();
                    $(".fb_steps_wrapper").append(t);

                    if ($this.cartBackBtn) {
                        $(".fb_cart_back").hide();
                    }

                    a.lodingRemove();

                    // value assign false
                    $this.cartBackBtn = false;
                },
            });
        },
        cartQuantityPlusMinusEvent: function () {
            let $this = this;

            /* Increase */
            $(document).on("click", ".fb_plus2", function (e) {
                e.preventDefault();

                let $qty = $(this).parent().find('[name="fb_quantity"]');
                let $pid = $(this).data("product_id");

                let currentVal = parseInt($qty.val());

                if (!isNaN(currentVal)) {
                    let q = currentVal + 1;

                    $qty.val(q);
                    $this.getCartItemsAfterQuantityUpdate(q, $pid);
                }
            });

            /* Decrease */
            $(document).on("click", ".fb_minus2", function (e) {
                e.preventDefault();

                let $qty = $(this).parent().find('[name="fb_quantity"]');
                let $pid = $(this).data("product_id");
                let currentVal = parseInt($qty.val());
                if (!isNaN(currentVal) && currentVal > 1) {
                    let q = currentVal - 1;
                    $qty.val(q);
                    $this.getCartItemsAfterQuantityUpdate(q, $pid);
                }
            });
        },
        getCartItemsAfterQuantityUpdate: function ($qty, $pid) {
            let $this = this;
            $(".remove_cart_item")
                .css("pointer-events", "none")
                .fadeTo("fast", 0.3);
            $(".fb_minus2").css("pointer-events", "none").fadeTo("fast", 0.3);
            $(".fb_plus2").css("pointer-events", "none").fadeTo("fast", 0.3);

            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "woo_mini_cart_qty_update",
                    item_qty: $qty,
                    item_id: $pid,
                },
                success: function (res) {
                    $(".step-cart").remove();
                    $this.getCartItems();
                    $this.cartCount();
                },
            }).always(function () {
                $(".remove_cart_item")
                    .css("pointer-events", "auto")
                    .fadeTo("fast", 1);
                $(".fb_minus2").css("pointer-events", "auto").fadeTo("fast", 1);
                $(".fb_plus2").css("pointer-events", "auto").fadeTo("fast", 1);
            });
        },
        cartCount: function () {
            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "woo_get_cart_count",
                },
                success: function (res) {
                    $(".fb_cart_count").text(res);
                },
            });
        },
        cartBack: function () {
            $(document).on("click", ".fb_cart_back", function () {
                $(".step-cart").remove();
                $(".step-product-info").show();
                $(".fb_add_to_cart_ajax").show();

                // Active Tab
                a.tabDeactive();
                a.tabActive(".fb_product_tab");
            });
        },
        login: function () {
            let $this = this;

            $(document).on("submit", "#fb_form_log_in", function (e) {
                e.preventDefault();

                let $thisObj = $(this);

                let data = $thisObj.serialize();

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "login_action",
                        data: data,
                        security: $thisObj.find('[name="security"]').val(),
                    },
                    dataType: 'json',
                    success: function (res) {
                        let r = res.data;

                        if (r.loggedin == true) {
                            window.location.href = foodbookobj.cart_url;
                        } else {
                            $(".fb-alert").remove();
                            $thisObj.prepend(
                                '<div class="fb-alert fb-alert-danger">' +
                                    r.message +
                                    "</div>"
                            );
                        }
                    },
                });
            });
        },
        register: function () {
            let $this = this;

            $(document).on("submit", "#fb_form_signup", function (e) {
                e.preventDefault();

                let $thisObj = $(this);

                let data = $thisObj.serialize();

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "registration_action",
                        data: data,
                        security: $thisObj.find('[name="security"]').val()
                    },
                    success: function (res) {
                        let r = res.data;

                        if (r.loggedin == true) {
                            window.location.href = foodbookobj.cart_url;
                        } else {
                            $(".fb-alert").remove();
                            $thisObj.prepend(
                                '<div class="fb-alert fb-alert-danger">' +
                                    r.message +
                                    "</div>"
                            );
                        }
                    },
                });
            });
        },
        addCouponcode: function () {
            $(document).on("click", ".fb_add_coupon", function () {
                let $t = $(this).parent().find('[name="coupon_code"]');

                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "woo_add_discount",
                        coupon_code: $t.val(),
                    },
                    success: function (res) {
                        $.ajax({
                            post: "post",
                            url: foodbookobj.ajaxurl,
                            data: {
                                action: "woo_get_checkout_data",
                            },
                            dataType: 'json',
                            success: function (res) {
                                let temp = wp.template("fb_billing_summary");
                                let t = temp(res.data);

                                $(".fb-billing-summary").html(t);
                            },
                        });
                    },
                });
            });
        },
        removeCouponcode: function () {
            let $t = this;

            $(document).on("click", ".fb_remove_coupon", function (e) {
                e.preventDefault();
                let $this = $(this),
                    $url = $this.data("url"),
                    $code = $this.data("coupon");

                $.post($url + "?remove_coupon=" + $code).done(function (data) {
                    $.ajax({
                        post: "post",
                        url: foodbookobj.ajaxurl,
                        data: {
                            action: "woo_get_checkout_data",
                        },
                        success: function (res) {
                            let temp = wp.template("fb_billing_summary");
                            let t = temp(res.data);

                            $(".fb-billing-summary").html(t);
                        },
                    });
                });
            });
        },
        responsiveSidebarShow: function () {
            $(".fb-show-sidebar").on("click", function (e) {
                e.preventDefault();
                $(".fb_sidebar").toggle("slow");
            });
        },
    };

    a = {
        init: function () {
            let $this = this;
            //SVG Image
            $this.SVGImage();
            //
            $this.checkoutCoupon();
            //
            $this.invoicePrint();
            //
            $this.checkoutPageScheduleType();
            $this.extraFeaturesCollapse();

            $this.flyingCartForSimpleProduct();
            $this.singleProductAjaxCart();
        },
        singleProductAjaxCart: function () {
            $(document.body).on(
                "click",
                "form .single_add_to_cart_button",
                function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var $this = $(this),
                        $form = $this.closest("form.cart"),
                        $button = $form.find(".single_add_to_cart_button"),
                        url = $form.attr("action")
                            ? $form.attr("action")
                            : window.location.href,
                        data = $form
                            .find("select, input, textarea")
                            .serialize();

                    if (data.search("add-to-cart") === -1) {
                        data +=
                            "&add-to-cart=" +
                            $form.find("[name=add-to-cart]").val();
                    }
                    data += "&action=foodbook_wc_single_add_to_cart";
                    //data += '&action=woo_fb_ajax_add_to_cart';

                    $.ajax({
                        type: "post",
                        url: foodbookobj.ajaxurl,
                        data: data,
                        success: function (response) {
                            if (response.error) {
                                location.href = window.location.href;
                                return false;
                            }

                            $(document.body)
                                .trigger("added_to_cart", [
                                    response.fragments,
                                    response.cart_hash,
                                    $this,
                                ])
                                .trigger("wc_fragment_refresh");
                        },
                    });
                }
            );
        },
        SVGImage: function () {
            $(window).on("load", function () {
                $("img.fb_svg").each(function () {
                    let $img = $(this);
                    let imgID = $img.attr("id");
                    let imgClass = $img.attr("class");
                    let imgURL = $img.attr("src");

                    $.get(
                        imgURL,
                        function (data) {
                            // Get the SVG tag, ignore the rest
                            let $svg = $(data).find("svg");

                            // Add replaced image's ID to the new SVG
                            if (typeof imgID !== "undefined") {
                                $svg = $svg.attr("id", imgID);
                            }
                            // Add replaced image's classes to the new SVG
                            if (typeof imgClass !== "undefined") {
                                $svg = $svg.attr(
                                    "class",
                                    imgClass + " replaced-svg"
                                );
                            }

                            // Remove any invalid XML tags as per http://validator.w3.org
                            $svg = $svg.removeAttr("xmlns:a");

                            // Check if the viewport is set, else we gonna set it if we can.
                            if (
                                !$svg.attr("viewBox") &&
                                $svg.attr("height") &&
                                $svg.attr("width")
                            ) {
                                $svg.attr(
                                    "viewBox",
                                    "0 0 " +
                                        $svg.attr("height") +
                                        " " +
                                        $svg.attr("width")
                                );
                            }

                            // Replace image with new SVG
                            $img.replaceWith($svg);
                        },
                        "xml"
                    );
                });
            });
        },
        checkoutCoupon: function () {
            let coupon2 = $(".checkout_coupon");
            coupon2.insertAfter(
                ".shop_table.woocommerce-checkout-review-order-table"
            );
        },
        alert: function (data) {
            let temp = wp.template("fb_modal_alert");
            let t = temp(data);
            $("body").append(t);

            setTimeout(function () {
                $(".fb-alert-wrapper").fadeOut("400", function () {
                    $(".fb-alert-wrapper").remove();
                });
            }, 3000);
        },
        lodingMarkup: function () {
            let html = "";
            html += '<div class="fb-loading">';
            html += '<div class="circle"></div>';
            html += '<div class="circle"></div>';
            html += '<div class="circle"></div>';
            html += '<div class="shadow"></div>';
            html += '<div class="shadow"></div>';
            html += '<div class="shadow"></div>';
            html += "<span>" + foodbookobj.get_text.loading + "</span>";
            html += "</div>";

            return html;
        },
        lodingRemove: function () {
            $(".fb-loading").fadeOut("slow", function () {
                $(this).remove();
            });
        },
        quantityPlusMinusEvent: function () {
            /* Increase */
            $(document).on("click", ".fb_plus", function (e) {
                e.preventDefault();

                let $qty = $(this).parent().find('[name="fb_quantity"]');

                let currentVal = parseInt($qty.val());

                if (!isNaN(currentVal)) {
                    let q = currentVal + 1;

                    $qty.val(q);
                }
            });

            /* Decrease */
            $(document).on("click", ".fb_minus", function (e) {
                e.preventDefault();

                let $qty = $(this).parent().find('[name="fb_quantity"]');
                let currentVal = parseInt($qty.val());
                if (!isNaN(currentVal) && currentVal > 1) {
                    let q = currentVal - 1;
                    $qty.val(q);
                }
            });
        },

        tabActive: function (selector) {
            $(selector).addClass("active");
        },
        tabDeactive: function () {
            $(".fb_steps_item").removeClass("active");
        },
        extraFeaturesCollapse: function () {
            $(document).on(
                "click",
                ".fb-product-extra-group-title",
                function () {
                    let $this = $(this);
                    $this
                        .closest(".fb-wrap-selector")
                        .find(".fb_extra_group_wrap")
                        .slideToggle();
                    $this.toggleClass("active");
                }
            );
        },
        addExtraFeatures: function () {
            let $thisObj = this,
                EP = 0;
            // Add to Cart button disabled enable on selecte required option
            $thisObj.cartButtonDisabledOnRequiredOptions();

            // extra options change event
            $(document).on("change", ".product-extra-options", function (e) {
                let ob = [],
                    $that = $(this);

                // Required extra item check
                $("[data-extra-group]").each(function () {
                    let $t = $(this),
                        y = $t.data("extra-group"),
                        r = $t.data("extra-required-count"),
                        m = $t.data("extra-max-count"),
                        c = $t.find(".product-extra-options");

                    let count = 0;

                    c.each(function () {
                        if ($(this).is(":checked")) {
                            count++;
                        }
                    });
                    ob.push({ group: y, count: count, required: r, max: m });
                });

                //
                $.each(ob, function (index, item) {
                    let $groupSelector = $(
                            '[data-extra-group="' + item.group + '"]'
                        ),
                        $groupSelectorInner = $groupSelector.closest(
                            ".fb_form_input_list"
                        ),
                        $groupSelectorRequiredMsg =
                            $groupSelectorInner.find(".required-msg"),
                        $groupSelectorSelectedCount =
                            $groupSelectorInner.find(".selectedcount");

                    // min select item logic
                    if (item.count >= item.required) {
                        $groupSelectorRequiredMsg.fadeTo("slow", 0);
                        $groupSelectorSelectedCount.val("true");
                    } else {
                        $groupSelectorRequiredMsg.fadeTo("slow", 1);
                        $groupSelectorSelectedCount.val("false");
                    }

                    // Max select item logic
                    if (item.max && item.count >= item.max) {
                        $groupSelector
                            .find(".product-extra-options")
                            .not(".product-extra-options:checked")
                            .not('[type="radio"]')
                            .attr("disabled", true)
                            .parent("label")
                            .fadeTo("slow", 0.5);
                    } else {
                        $groupSelector
                            .find(".product-extra-options")
                            .attr("disabled", false)
                            .parent("label")
                            .fadeTo("slow", 1);
                    }
                });

                // Add to Cart button disabled enable on selecte required option
                $thisObj.cartButtonDisabledOnRequiredOptions();

                // Price Calculate

                let el = document
                        .querySelector("[data-item-price]")
                        .getAttribute("data-item-price"),
                    ex = 0;

                $(".product-extra-options").each(function () {
                    if ($(this).is(":checked")) {
                        let p = $(this).data("price");
                        ex += parseFloat(p);
                    }
                });

                let y = parseFloat(ex) + parseFloat(el);

                $(".fb_total_Price").html(
                    a.currency_symbol_position(
                        a.addThousandsSeparator(
                            y.toFixed(foodbookobj.price_decimals)
                        )
                    )
                );
                if (foodbookobj.show_extra_feature_in_single_product) {
                    $(".fb_total_product_extra_price").html(
                        a.currency_symbol_position(
                            a.addThousandsSeparator(
                                ex.toFixed(foodbookobj.price_decimals)
                            )
                        )
                    );
                    $(".foodbook_total_extra_price").val(parseFloat(ex));
                }
            });
        },

        cartButtonDisabledOnRequiredOptions: function () {
            let cartBtn = $(".fb_add_to_cart_ajax"),
                $getCountStatus = $(".selectedcount")
                    .map(function () {
                        return [$(this).val()];
                    })
                    .get();
            let singleCartBtn = $(".single_add_to_cart_button");

            // Product variation attribute
            let a = $("[data-attribute-count]"),
                $count = a.data("attribute-count");
            //
            let grs = $.inArray("false", $getCountStatus);
            //
            if (
                grs != "-1" ||
                ($count > 0 && $count != a.find("input:checked").length)
            ) {
                cartBtn.attr("disabled", true).fadeTo("slow", 0.3);
                if (foodbookobj.show_extra_feature_in_single_product)
                    singleCartBtn.attr("disabled", true).fadeTo("slow", 0.3);
            } else {
                cartBtn.attr("disabled", false).fadeTo("fast", 1);
                if (foodbookobj.show_extra_feature_in_single_product)
                    singleCartBtn.attr("disabled", false).fadeTo("fast", 1);
            }
        },
        sendMail: function () {
            $("#invitemail").on("submit", function (e) {
                e.preventDefault();

                let $this = $(this),
                    $email = $this.find('[name="invite_mail"]').val();

                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "invitation_mail_action",
                        mail: $email,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $this.append('<p class="invite-alert">' + res + "</p>");

                        $(".invite-alert").delay("3000").fadeOut("slow");
                    },
                });
            });
        },
        flyingCart: function () {
            $(".ajax_add_to_cart").on("click", function () {
                let cart = $(".fb_cart_icon");
                let imgtodrag = $(".fb_product_details_img").find("img").eq(0);
                if (imgtodrag) {
                    let imgclone = imgtodrag
                        .clone()
                        .offset({
                            top: imgtodrag.offset().top,
                            left: imgtodrag.offset().left,
                        })
                        .css({
                            opacity: "0.5",
                            position: "absolute",
                            height: "150px",
                            width: "150px",
                            "z-index": "100000000",
                        })
                        .appendTo($("body"))
                        .animate(
                            {
                                top: cart.offset().top + 10,
                                left: cart.offset().left + 10,
                                width: 75,
                                height: 75,
                            },
                            1000,
                            "easeInOutExpo"
                        );

                    setTimeout(function () {
                        cart.addClass("fb-shake-animation");
                        //
                        setTimeout(function () {
                            cart.removeClass("fb-shake-animation");
                        }, 1000);
                    }, 1500);

                    imgclone.animate(
                        {
                            width: 0,
                            height: 0,
                        },
                        function () {
                            $(this).detach();
                        }
                    );
                }
            });
        },
        flyingCartForSimpleProduct: function () {
            $(document).on(
                "click",
                ".fb_order_cart_button_simple",
                function (e) {
                    let cart = $(".fb_cart_icon");
                    let imgtodrag = $(this)
                        .closest(".fb_single_product_item")
                        .find(".fb_product_thumb img"); //$('.fb_product_thumb').find("img").eq(0);
                    if (imgtodrag) {
                        let imgclone = imgtodrag
                            .clone()
                            .offset({
                                top: imgtodrag.offset().top,
                                left: imgtodrag.offset().left,
                            })
                            .css({
                                opacity: "0.5",
                                position: "absolute",
                                height: "150px",
                                width: "150px",
                                "z-index": "100000000",
                            })
                            .appendTo($("body"))
                            .animate(
                                {
                                    top: cart.offset().top + 10,
                                    left: cart.offset().left + 10,
                                    width: 75,
                                    height: 75,
                                },
                                1000,
                                "easeInOutExpo"
                            );

                        setTimeout(function () {
                            cart.addClass("fb-shake-animation");
                            //
                            setTimeout(function () {
                                cart.removeClass("fb-shake-animation");
                            }, 1000);
                        }, 1500);

                        imgclone.animate(
                            {
                                width: 0,
                                height: 0,
                            },
                            function () {
                                $(this).detach();
                            }
                        );
                    }
                }
            );
        },
        invoicePrint: function () {
            // Print event
            let $print = $(document).find(".fb-inv-print"),
                $printBack = $(document).find(".fb-inv-back");

            $print.on("click", function () {
                let t = $(this).closest(".fb_modal_content"),
                    i = $(t).find(".content-inner-hide"),
                    e = $(t).find(".fb-invoice-template");

                i.hide();
                e.show();
                $(this).closest(".print-btn-area").find(".fb-inv-back").show();
                e.print({ addGlobalStyles: true });
            });

            // Print Preview
            $printBack.on("click", function () {
                let t = $(this).closest(".fb_modal_content"),
                    i = $(t).find(".content-inner-hide"),
                    e = $(t).find(".fb-invoice-template");

                i.show("slow");
                e.hide("slow");
                $(this).hide("slow");
            });
        },
        currency_symbol_position: function (price = "") {
            let currency_pos = foodbookobj.currency_pos,
                $currency = foodbookobj.currency,
                $price;

            switch (currency_pos) {
                case "right":
                    $price = price + $currency;
                    break;
                case "left_space":
                    $price = $currency + " " + price;
                    break;
                case "right_space":
                    $price = price + " " + $currency;
                    break;
                default:
                    $price = $currency + price;
                    break;
                // code block
            }

            return $price;
        },
        pageAutoRefresh: function () {
            if (foodbookobj.is_page_custom_admin) {
                let time = foodbookobj.page_auto_reload_time;
                setTimeout("location.reload(true);", time + "000");
            }
        },
        productListReadMore: function () {
            // Configure/customize these variables.
            let showChar = foodbookobj.characters; // How many characters are shown by default
            let ellipsestext = "...";
            let moretext = foodbookobj.get_text.show_more;
            let lesstext = foodbookobj.get_text.less;

            $(".fb-read-more").each(function () {
                let content = $(this).html();

                if (content.length > showChar) {
                    let c = content.substr(0, showChar);
                    let h = content.substr(showChar, content.length - showChar);

                    let html =
                        c +
                        '<span class="moreellipses">' +
                        ellipsestext +
                        '&nbsp;</span><span class="morecontent"><span>' +
                        h +
                        '</span>&nbsp;&nbsp;<a href="" class="morelink">' +
                        moretext +
                        "</a></span>";

                    $(this).html(html);
                }
            });

            $(".morelink").on("click", function () {
                if ($(this).hasClass("less")) {
                    $(this).removeClass("less");
                    $(this).html(moretext);
                } else {
                    $(this).addClass("less");
                    $(this).html(lesstext);
                }
                $(this).parent().prev().toggle();
                $(this).prev().toggle();
                return false;
            });
        },
        addThousandsSeparator: function (nStr) {
            nStr += "";
            let x = nStr.split(".");
            let x1 = x[0];
            let x2 =
                x.length > 1 ? foodbookobj.wc_decimal_separator + x[1] : "";
            let rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(
                    rgx,
                    "$1" + foodbookobj.wc_thousand_separator + "$2"
                );
            }
            return x1 + x2;
        },
        removeThousandsSeparator: function (selector) {
            let $s = $("[data-" + selector + "]"),
                $v = $s.data(selector);

            if (
                typeof $v !== "undefined" &&
                $v !== null &&
                $v.toString().includes(",")
            ) {
                let $d = $v.replace(/,/g, "");

                $s.attr("data-" + selector, $d);
            }
        },
        checkoutPageDateField: function () {
            $(".foodbook-date-field").datepicker({
                dateFormat: foodbookobj.datepicker_format,
            });
        },
        checkoutPageScheduleType: function () {
            let s = $('[name="fb_delivery_schedule_options"]'),
                t = $(".dp-date-wrapper"),
                deliveryDate = $('[name="fb_delivery_date"] option'),
                timeWrapper = $(".fb-delivery-time-wrapper");

            if (s.val() == "todayDelivery") {
                t.hide();
            }
            s.on("click", function () {
                let $this = $(this);

                if ($this.val() == "scheduleDelivery") {
                    t.show();

                    if ($('[name="fb_delivery_date"]').val() == "") {
                        timeWrapper.hide();
                    }
                } else {
                    t.hide();
                    deliveryDate.prop("selected", function () {
                        return this.defaultSelected;
                    });
                    $("#fb_delivery_date").change();
                    timeWrapper.fadeIn();
                }
            });
        },
        orderStartButton: function () {
            let $selectedBranch = $(".fb_modal_location")
                .find('[name="fb_pickup_branch"]')
                .val();

            if (!foodbookobj.is_multi_branch || $selectedBranch) {
                $(".fb-ability-checker-form-wrapper")
                    .find(".fb-availability-check-result")
                    .append(
                        '<div class="fb-availability-check-buton-order-start"><button id = "pickup_start_order_btn" class="fb_close_modal fb_btn_fill">' +
                            foodbookobj.get_text.start_order +
                            "</button></div>"
                    )
                    .show();
            }
        },
        emptyOrderStartButton: function () {
            $(".fb-availability-check-buton-order-start").remove();
        },
    };

    // Init
    $(window).on("load", function () {
        m.init();
        i.init();
        a.init();
        i.selectedBranchSetCheckout();
        foodbookobj.foodbook.m = m;
        foodbookobj.foodbook.i = i;
        foodbookobj.foodbook.a = a;
    });

    /**
     *  Custom admin scripts
     */

    admin = {
        lastButtonClicked: "admin-order-date-filter",
        init: function () {
            let $this = this;
            console.log("FoodBook: admin.init() started");

            var currentDate = new Date();
            var formattedDate =
                currentDate.getMonth() +
                1 +
                "/" +
                currentDate.getDate() +
                "/" +
                currentDate.getFullYear();

            try {
                $("#admin-order-date-picker")
                    .datepicker({
                        dateFormat: foodbookobj.datepicker_format,
                        inline: true,
                        defaultDate: currentDate,
                        onSelect: function (dateText, inst) {
                            var date = $(this).datepicker("getDate"),
                                day = date.getDate(),
                                month = date.getMonth() + 1,
                                year = date.getFullYear();

                            $(this).data("getdate", month + "/" + day + "/" + year);
                        },
                    })
                    .data("getdate", formattedDate);

                $("#admin-delivery-date-picker")
                    .datepicker({
                        dateFormat: foodbookobj.datepicker_format,
                        inline: true,
                        defaultDate: currentDate,
                        onSelect: function (dateText, inst) {
                            var date = $(this).datepicker("getDate"),
                                day = date.getDate(),
                                month = date.getMonth() + 1,
                                year = date.getFullYear();

                            $(this).data("getdate", month + "/" + day + "/" + year);
                        },
                    })
                    .data("getdate", formattedDate);
            } catch (e) {
                console.warn("FoodBook: Datepicker init failed", e);
            }

            // CRITICAL: Register event handlers FIRST — these must always bind
            $this.OrderViewModalClose();
            $this.orderViewModal();
            $this.notificationClickedHandler();
            console.log("FoodBook: Critical event handlers registered");

            try {
                // Order Tracking status chnage
                $this.OrderTrackingStatusChnage();

                // Pre order data filter
                $this.preOrderDataFilter();

                //Delivery Date Filter
                $this.deliveryDateFilter();

                // current orders data filter
                $this.currentOrdersFilter();
                // ajax get order status notification count
                if (foodbookobj.is_manager_page) {

                    $this.notificationCount();
                    // Order statistic
                    $this.orderStatistics();
                    // Order real time Update Order Status
                    $this.realtimeUpdateOrderStatus();

                }
                if (foodbookobj.is_delivery_boy) {
                    $this.checkForChangeInOrderList();
                    // Order real time Update Order Status
                    $this.realtimeUpdateOrderStatus();
                }
                // Data table
                $this.dataTable();

                // delivery boy assign ajax handler
                $this.deliveryAssign();

                // Order branch transfer ajax handler
                $this.OrderBranchTransfer();
            } catch (e) {
                console.error("FoodBook: admin.init() partial error", e);
            }

            try {
                // Delivery Type
                $this.deliveryType();
                var show_notification = true;
                if (
                    "current_tab" in foodbookobj &&
                    foodbookobj.current_tab != "online-orders"
                )
                    show_notification = false;

                if (foodbookobj.is_manager_page && show_notification) {
                    $this.newOrderNotification();
                }

                $this.dataFilter();

                $(document).on(
                    "click",
                    ".fb-admin-btn, .order-date-filter, .delivery-date-filter, .preorder-date-filter, .current-orders-filter",
                    function () {
                        $this.recordButtonClick(this.id);
                        $('.fb_input_wrapper select[name="branch"]').on(
                            "change",
                            function () {
                                // Your code to handle the change event
                                $("#admin-current-orders").hide();
                                $("#admin-all-pre-order").show();
                            }
                        );
                    }
                );
            } catch (e) {
                console.error("FoodBook: admin.init() secondary error", e);
            }

            // Inicializar tooltips con posicionamiento dinámico
            $this.initializeSidebarTooltips();

            // Garantizar que barra de búsqueda DataTables siempre sea visible
            $this.ensureDataTablesSearchVisible();

            console.log("FoodBook: admin.init() completed");
        },
        initializeSidebarTooltips: function () {
            let $that = this;

            // Manejar hover de ícono de información
            $(document).on("mouseenter", ".sidebar-panic-info-icon", function () {
                let $icon = $(this);
                let $tooltip = $icon.find(".sidebar-panic-tooltip");

                if ($tooltip.length === 0) return;

                // Obtener posición del ícono
                let iconRect = $icon[0].getBoundingClientRect();
                let tooltipWidth = 240; // max-width del tooltip
                let tooltipHeight = 60; // estimado
                let offset = 15; // espacio entre botón y tooltip

                // Calcular posición
                let top = iconRect.top + (iconRect.height / 2) - (tooltipHeight / 2);
                let left = iconRect.right + offset;

                // Si no hay espacio a la derecha, posicionar a la izquierda
                if (left + tooltipWidth > window.innerWidth - 20) {
                    left = iconRect.left - tooltipWidth - offset;
                }

                // Asegurar que no salga del viewport
                if (top < 10) {
                    top = 10;
                }
                if (top + tooltipHeight > window.innerHeight - 10) {
                    top = window.innerHeight - tooltipHeight - 10;
                }

                // Aplicar posición con transición suave
                $tooltip.css({
                    "position": "fixed",
                    "top": top + "px",
                    "left": left + "px",
                    "opacity": "1",
                    "visibility": "visible",
                    "z-index": "99999"
                }).addClass("sidebar-tooltip-visible");
            });

            // Ocultar tooltip al salir del ícono
            $(document).on("mouseleave", ".sidebar-panic-info-icon", function () {
                let $tooltip = $(this).find(".sidebar-panic-tooltip");
                $tooltip.css({
                    "opacity": "0",
                    "visibility": "hidden"
                }).removeClass("sidebar-tooltip-visible");
            });
        },
        ensureDataTablesSearchVisible: function () {
            let $that = this;

            // Función para mostrar la barra de búsqueda
            let showSearchBar = function () {
                let $searchBar = $(".dataTables_filter");

                if ($searchBar.length > 0) {
                    console.log("DEBUG: Barra de búsqueda encontrada, asegurando visibilidad");

                    // Forzar visibilidad en ALL filter elements
                    $(".dataTables_filter, [id*='DataTables_Table_'][id*='_filter']").css({
                        "display": "flex !important",
                        "visibility": "visible !important",
                        "opacity": "1 !important",
                        "height": "auto !important",
                        "overflow": "visible !important"
                    });

                    // Asegurar que el label también sea visible
                    $(".dataTables_filter label, [id*='DataTables_Table_'][id*='_filter'] label").css({
                        "display": "flex !important",
                        "visibility": "visible !important",
                        "opacity": "1 !important"
                    });

                    // Asegurar que el input también sea visible
                    $(".dataTables_filter input, [id*='DataTables_Table_'][id*='_filter'] input").css({
                        "display": "block !important",
                        "visibility": "visible !important",
                        "opacity": "1 !important"
                    });
                } else {
                    console.warn("DEBUG: Barra de búsqueda NO encontrada");
                }
            };

            // Mostrar al cargar
            showSearchBar();

            // Monitorear cambios en DataTables (re-dibujos y inicializaciones)
            $(document).on("draw.dt init.dt", ".foodbook-order-data-table, .foodbook-order-list", function () {
                console.log("DEBUG: DataTable evento draw.dt o init.dt, asegurando visibilidad de búsqueda");
                setTimeout(showSearchBar, 100);
            });

            // Ejecutar cada 2 segundos para garantizar visibilidad (failsafe)
            setInterval(showSearchBar, 2000);
        },
        recordButtonClick: function (buttonId) {
            this.lastButtonClicked = buttonId;
        },
        notificationClickedHandler: function () {
            let $this = this;
            $(document).on(
                "click",
                ".fb-admin-order-push-notification",
                function () {
                    $this.recordButtonClick("admin-current-orders");
                    $(document).find(".current-orders-filter").click();
                }
            );
        },
        OrderViewModalClose: function () {
            function removeModal() {
                $(".fb_popup_modal").removeClass("open").fadeOut("300", function () {
                    // Remove from DOM immediately after fade-out completes to prevent flash
                    $(document).find(".orderadmin_popup_modal").remove();
                });
                $("body").removeClass("fbPopupModal-opened");
            }

            //
            $(document).on("click", ".fb_close_modal", removeModal);

            if (foodbookobj.is_active_modal_close_btn) {
                $(".fb_popup_modal").on("click", function (e) {
                    let isShow = e.target === e.currentTarget;

                    if (isShow) {
                        removeModal();
                    }
                });

                $(document).on("keydown", function (e) {
                    if (e.key === "Escape") {
                        removeModal();
                    }
                });
            }
        },
        orderViewModal: function () {
            let $that = this;

            // Use frontend-specific guard to avoid conflict with admin.js
            if (window.__fbFrontendViewOrderBound) {
                console.log('[FoodBook] orderViewModal already bound, skipping');
                return;
            }
            window.__fbFrontendViewOrderBound = true;
            console.log('[FoodBook] Binding orderViewModal with namespace');

            // Unbind any previous handlers first (safety measure)
            jQuery(document).off("click.fbFrontendViewOrder", ".fb-view-order");

            // Use namespaced event with jQuery explicit and debounce
            let clickTimeout = null;
            jQuery(document).on("click.fbFrontendViewOrder", ".fb-view-order", function (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                let $this = jQuery(this),
                    $body = jQuery("body"),
                    $id = $this.data("order-id");

                console.log('[FoodBook] View order clicked', {orderId: $id, isDisabled: $this.prop("disabled")});

                if (!$id) {
                    console.error("FoodBook: No order ID found on button");
                    return false;
                }

                // Debounce: prevent rapid clicks
                if (clickTimeout) {
                    console.log('[FoodBook] Click debounced');
                    return false;
                }

                // Prevent if button is already disabled or loading
                if ($this.prop("disabled") || $this.hasClass('fb-loading')) {
                    console.log('[FoodBook] Button disabled or loading, aborting');
                    return false;
                }

                // Set debounce timeout
                clickTimeout = setTimeout(function() {
                    clickTimeout = null;
                }, 1000);

                // Remove any existing modal before opening a new one
                jQuery(".orderadmin_popup_modal").remove();
                $body.removeClass("fbPopupModal-opened");

                // Mark as loading
                $this.addClass('fb-loading').prop("disabled", true);
                let originalText = $this.text();
                $this.text("Loading...");

                console.log('[FoodBook] Making AJAX request for order', $id);

                jQuery.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "order_data_action",
                        order_id: $id,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        try {
                            console.log('[FoodBook] AJAX success, parsing data');
                            let r = typeof res === "object" ? res : JSON.parse(res);
                            // Modal wrapper
                            let modalTemp = wp.template("fb_order_modal");
                            let modal = modalTemp(r);

                            $body.append(modal);

                            $body.addClass("fbPopupModal-opened");
                            $body.find(".fb_popup_modal").fadeIn("300");

                            // Re-bind reminder events after modal is loaded
                            if (typeof window.FoodbookOrderReminders !== 'undefined' && window.FoodbookOrderReminders.bindUIEvents) {
                                window.FoodbookOrderReminders.bindUIEvents();
                            }

                            // Update invoice dom
                            a.invoicePrint();
                            console.log('[FoodBook] Modal opened successfully');
                        } catch (e) {
                            console.error("FoodBook: Error parsing order data", e, res);
                            alert("Error loading order details. Please try again.");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("FoodBook: AJAX error loading order", error);
                        alert("Error loading order details. Please check your connection.");
                    },
                    complete: function () {
                        $this.removeClass('fb-loading').prop("disabled", false).text(originalText);
                        console.log('[FoodBook] AJAX complete');
                    },
                });

                return false;
            });
        },
        dataFilter: function () {
            let $this = this;

            $(document).on("click", ".order-date-filter", function (e) {

                e.preventDefault();

                let $date = $(this)
                    .closest(".fb_input_wrapper")
                    .find("[data-getdate]")
                    .data("getdate");
                var today = new Date().toLocaleDateString("en-US", {
                    month: "numeric",
                    day: "numeric",
                    year: "numeric",
                });
                var optionalParameter = {
                    orderType: $("#foodbook_pos_order_types").val(),
                    posMachine: $("#foodbook_manager_pos_machine").val(),
                };

                if ($date == today) {
                    $(document).find(".preorder-date-filter").show();
                    $(document).find(".current-orders-filter").hide();
                }
                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "manager_date_filter_data_action",
                        date: $date,
                        managertype: foodbookobj.managerType,
                        optionalParameter: JSON.stringify(optionalParameter),
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $(".foodbook-manager-data").html(res);

                        // update
                        $this.updateOnEvent(optionalParameter);
                    },
                });
            });
        },
        preOrderDataFilter: function () {
            let $this = this;

            $(document).on("click", ".preorder-date-filter", function (e) {
                e.preventDefault();
                $(".preorder-date-filter").hide();
                $(".current-orders-filter").show();

                let $date = $(this)
                        .closest(".fb_input_wrapper")
                        .find("[data-getdate]")
                        .data("getdate"),
                    $allPreorder = $(this).data("all-preorder");

                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "preorder_date_filter_data_action",
                        date: $date,
                        preorder: $allPreorder,
                        managertype: foodbookobj.managerType,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $(".foodbook-manager-data").html(res);

                        $this.dataTable();
                    },
                });
            });
        },
        deliveryDateFilter: function () {
            let $this = this;

            $(document).on("click", ".delivery-date-filter", function (e) {

                e.preventDefault();
                let $date = $("#admin-delivery-date-picker").data("getdate");
                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "preorder_date_filter_data_action",
                        date: $date,
                        preorder: null,
                        managertype: foodbookobj.managerType,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $(".foodbook-manager-data").html(res);
                    },
                });
            });
        },
        currentOrdersFilter: function () {
            let $this = this;

            $(document).on("click", ".current-orders-filter", function (e) {
                e.preventDefault();

                $(".current-orders-filter").hide();
                $(".preorder-date-filter").show();
                //let $date = $( '.order-date').data('getdate');

                var currentDate = new Date();

                var formattedDate =
                    currentDate.getMonth() +
                    1 +
                    "/" +
                    currentDate.getDate() +
                    "/" +
                    currentDate.getFullYear();

                $("#admin-order-date-picker").datepicker(
                    "setDate",
                    currentDate
                );

                var today = new Date().toLocaleDateString("en-US", {
                    month: "numeric",
                    day: "numeric",
                    year: "numeric",
                });
                $.ajax({
                    type: "post",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "manager_date_filter_data_action",
                        date: today,
                        managertype: foodbookobj.managerType,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $(".foodbook-manager-data").html(res);
                        //udpate orderstatistics
                        $this.orderStatistics(today);
                        // update order status notification number
                        $this.notificationCount(today);
                        // update Data table
                        $this.dataTable();
                    },
                });
            });
        },
        OrderTrackingStatusChnage: function () {
            let $that = this;

            $(document).on("click", "[data-tracking-status]", function () {
                let $this = $(this),
                    $orderID = $this.data("orderid"),
                    $status = $this.data("tracking-status");

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "order_tracking_status_action",
                        orderId: $orderID,
                        status: $status,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $(".status-active").removeClass("status-active");
                        $this.addClass("status-active");
                        $this.prevAll().addClass("fb-d-none");

                        // notification count change
                        //$that.ajaxBranchManager();
                        $that.orderStatistics();
                        $that.notificationCount();
                        $that.updateOrderColumnByid($orderID);
                    },
                });
            });
            $(document).on(
                "change",
                '[name="fb_quick_status_change"]',
                function () {
                    let $this = $(this),
                        $orderID = $this.data("orderid"),
                        $status = $this.val();
                    var optionalParameter = {
                        orderType: $("#foodbook_pos_order_types").val(),
                        posMachine: $("#foodbook_admin_pos_machine").val(),
                    };
                    if ($status != "")
                        $.ajax({
                            type: "POST",
                            url: foodbookobj.ajaxurl,
                            data: {
                                action: "order_tracking_status_action",
                                orderId: $orderID,
                                status: $status,
                                optionalParameter:
                                    JSON.stringify(optionalParameter),
                                security: foodbookobj.ajaxSecurity
                            },
                            beforeSend: function () {
                                var workingText =
                                    foodbookobj.get_text.working || "Working";
                                $this
                                    .closest("td")
                                    .find(".loading-area")
                                    .empty()
                                    .append(
                                        '<p style="color:green;font-weight:600;">' +
                                            workingText +
                                            "..........</p>"
                                    );
                            },
                            success: function (res) {
                                if (res == "success") {
                                    var statusChangeText =
                                        foodbookobj.get_text
                                            .status_has_been_changed ||
                                        "Status has been changed";
                                    $this
                                        .closest("td")
                                        .find(".loading-area")
                                        .empty()
                                        .append(
                                            '<p style="color:green;font-weight:600;">' +
                                                statusChangeText +
                                                ".</p>"
                                        );
                                    //$that.ajaxBranchManager();
                                    
                                    $that.orderStatistics(
                                        null,
                                        optionalParameter
                                    );
                                    $that.notificationCount(
                                        null,
                                        optionalParameter
                                    );
                                    $that.updateOrderRowByid($orderID);

                                    //location.reload(true);
                                }
                            },
                        });
                }
            );
        },
        checkForChangeInOrderList: function () {
            var run = true;
            if (run) {
                // Run the check every 10 seconds
                setInterval(function () {
                    // Get the date from the date picker or use the current date if empty
                    let y = document.querySelector(".order-date"),
                        $date = $(y).data("getdate");

                    // If $date is empty, use the current date
                    if (!$date) {
                        var currentDate = new Date();
                        var day = currentDate.getDate();
                        var month = currentDate.getMonth() + 1; // Months are zero-indexed
                        var year = currentDate.getFullYear();
                        $date = month + "/" + day + "/" + year;
                    }

                    var dataTable = $(".foodbook-order-data-table").DataTable();
                    var rows = dataTable.rows().nodes();
                    var orderIds = [];

                    $(rows).each(function (index, row) {
                        var orderId = $(row)
                            .find("td:eq(0)")
                            .text()
                            .trim()
                            .replace("#", "");
                        orderIds.push(orderId);
                    });

                    $.ajax({
                        type: "POST",
                        url: foodbookobj.ajaxurl,
                        data: {
                            action: "check_for_change_in_order_list_by_date_and_delivery_boy_id",
                            date: $date,
                            orderIds: orderIds, // Pass the array of first column values
                            security: foodbookobj.ajaxSecurity
                        },
                        dataType: "json",
                        success: function (res) {
                            if (res.orders_changed) {
                                $(document).find(".order-date-filter").click();
                            }
                        },
                    });
                }, 10000); // 10000 milliseconds = 10 seconds
            }
        },
        notificationCount: function (
            optionalDate = null,
            optionalParameter = null
        ) {
            let y = document.querySelector(".order-date"),
                $date = optionalDate ||
                    $(y).data("getdate") ||
                    $("#admin-order-date-picker").data("getdate") ||
                    $("[data-getdate]").first().data("getdate");

            if (!$date) {
                var today = new Date();
                $date = (today.getMonth() + 1) + "/" + today.getDate() + "/" + today.getFullYear();
            }

            var requestData = {
                action: "notification_number_action",
                date: $date,
                optionalParameter: JSON.stringify(optionalParameter),
                security: foodbookobj.ajaxSecurity
            };

            if (foodbookobj.branche_id) {
                requestData.branche_id = foodbookobj.branche_id;
            }

            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: requestData,
                success: function (res) {
                    $(document).find(".fb-order-notification").html(res);
                },
                error: function (xhr, status, error) {
                    console.error("FoodBook: notificationCount AJAX error", error);
                },
            });
        },
        updateOrderRowByid: function ($order_id) {
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "manager_get_order_row_content_by_id",
                    orderId: $order_id,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $("#datable-row-id-" + $order_id).html($(res).html());
                },
            });
        },
        realtimeUpdateOrderStatus: function () {

            let $that = this;

            // Ask server for updates every tick
            $(document).on('heartbeat-send', function (e, data) {
                
                data.get_order_status_updates = true;
            });

            // Receive updates
            $(document).on('heartbeat-tick', function (e, data) {
                
                if (data.fb_status_update) {

                    $.each(data.fb_status_update, function (orderId, timestamp) {
                        $that.updateOrderRowByid( orderId );

                    });

                }

            });

            // Make it refresh faster (15s default, 5s here)
            wp.heartbeat.interval('fast');
            
        },
        updateOrderColumnByid: function ($order_id) {
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "get_order_row_content_by_id",
                    orderId: $order_id,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    var $responseHtml = $(res);
                    var $orderRow = $("#datable-row-id-" + $order_id);

                    $orderRow
                        .find("td:eq(5)")
                        .html($responseHtml.find("td:eq(5)").html());
                    $orderRow
                        .find("td:eq(6)")
                        .html($responseHtml.find("td:eq(6)").html());
                    
                    // If active pos plugin
                    if ($orderRow[0].cells.length == 9) {
                        $orderRow
                        .find("td:eq(7)")
                        .html($responseHtml.find("td:eq(7)").html());
                    }
                    
                },
            });
        },
        update_order_table: function () {
            let $date = $(".order-date").data("getdate");
            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "manager_date_filter_data_action",
                    date: $date,
                    managertype: foodbookobj.managerType,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $(".foodbook-manager-data").html(res);

                    // update
                    //$this.updateOnEvent();
                },
            });
        },

        update_pre_order_table: function () {
            let $date = $(".preorder-date").data("getdate"),
                $allPreorder = $(this).data("all-preorder");

            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,

                data: {
                    action: "preorder_date_filter_data_action",
                    date: $date,
                    preorder: "PO", //$allPreorder,
                    managertype: foodbookobj.managerType,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $(".foodbook-manager-data").html(res);
                },
            });
        },
        dataTable: function () {
            $(document).ready(function () {
                // DataTable Default
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('.foodbook-order-data-table')) {
                    $(".foodbook-order-data-table").DataTable().destroy();
                }

                if (foodbookobj.is_delivery_boy) {
                    $(".foodbook-order-data-table").DataTable({
                        ordering: false,
                        language: {
                            emptyTable: foodbookobj.get_text.no_order_found, // Customize your message here
                        },
                    });
                } else {
                    $(".foodbook-order-data-table").DataTable({
                        order: [[0, "desc"]],
                        language: {
                            emptyTable: foodbookobj.get_text.no_order_found, // Customize your message here
                        },
                    });
                }
                // Click filter
                $(document).on("click", "[data-filter]", function () {
                    let t = $(this).data("filter");

                    $(".foodbook-order-data-table")
                        .DataTable()
                        .column(5)
                        .search(t, false, false)
                        .draw();
                });
            });
        },
        deliveryAssign: function () {
            $(document).on("click", "#delivery_assign", function (e) {
                e.preventDefault();
                e.stopPropagation();

                let $this = $(this),
                    $parent = $this.parent(),
                    $boy_id = $this.parent().find("#delivery_boy").val(),
                    $orderId = $this.data("orderid");

                // Validación: verificar que boy_id esté seleccionado
                if (!$boy_id || !$orderId) {
                    $(".assigned-alert").remove();
                    $parent.append(
                        '<p class="assigned-alert" style="color:#ef4444;">Error: Seleccione un domiciliario</p>'
                    );
                    setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "order_delivery_boy_assign_action",
                        boy_id: $boy_id,
                        orderId: $orderId,
                        security: foodbookobj.ajaxSecurity
                    },
                    dataType: 'json',
                    success: function (res) {
                        $(".assigned-alert").remove();
                        if (res.success == true) {
                            $parent.append(
                                '<p class="assigned-alert">' +
                                    foodbookobj.get_text.boy_assigned_success +
                                    "</p>"
                            );
                        } else {
                            $parent.append(
                                '<p class="assigned-alert">' +
                                    foodbookobj.get_text.boy_assigned_failed +
                                    "</p>"
                            );
                        }
                        // Auto-remover mensaje después de 3 segundos
                        setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                    },
                    error: function(xhr, status, error) {
                        $(".assigned-alert").remove();
                        $parent.append(
                            '<p class="assigned-alert" style="color:#ef4444;">Error de conexión</p>'
                        );
                        setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                    }
                });
            });
        },
        repopulateDeliveryBoySelect: function (branchId, orderId) {
            var branchDeliveryBoys =
            foodbookobj.branch_delivery_boys[branchId];
            var $assignedBranchIdElement = $("#assigned-branch-id-" + orderId);
            var $deliveryBoySelect = $assignedBranchIdElement
                .closest(".fb_modal_content")
                .find("#delivery_boy");

            // Clear the delivery boy select options
            $deliveryBoySelect.empty();

            if (branchDeliveryBoys) {
                $.each(branchDeliveryBoys, function (userId, userName) {
                    // Create a new option element
                    var option = $("<option></option>")
                        .attr("value", userId)
                        .text(userName);

                    $deliveryBoySelect.append(option);
                });
            }
        },
        OrderBranchTransfer: function () {
            let $that = this;

            $(document).on("click", "#order_transfer", function (e) {
                e.preventDefault();
                e.stopPropagation();

                console.log("===== DEBUG: ORDEN DE TRANSFERENCIA INICIADA =====");

                let $this = $(this),
                    $parent = $this.parent(),
                    $modal = $this.closest(".fbm-modal-container") || $this.closest(".fb_modal"),
                    $branchSelect = $this.parent().find("#branch_list"),
                    $branch_id = parseInt($branchSelect.val()),
                    $orderId = $this.data("orderid");

                console.log("DEBUG: Elemento clickeado", {
                    elemento: $this.attr("class"),
                    atributo_orderid: $this.data("orderid"),
                    parent_class: $parent.attr("class"),
                    modal_encontrado: $modal.length > 0
                });

                console.log("DEBUG: Elementos encontrados", {
                    branch_select_encontrado: $branchSelect.length,
                    branch_select_valor: $branchSelect.val(),
                    branch_id_parsed: $branch_id,
                    orderId: $orderId
                });

                let $assigned_branch_id = parseInt(
                    $("#assigned-branch-id-" + $orderId).val()
                );

                console.log("DEBUG: Branch IDs", {
                    selected: $branch_id,
                    assigned: $assigned_branch_id,
                    isNaN_selected: isNaN($branch_id),
                    isNaN_assigned: isNaN($assigned_branch_id)
                });

                // Validación: verificar que branch_id esté seleccionado
                if (isNaN($branch_id) || $branch_id === "") {
                    console.warn("DEBUG: Validación fallida - rama no seleccionada o inválida");
                    let $alertContainer = $modal.length ? $modal.find(".fbm-secondary-actions") : $parent;
                    $(".assigned-alert").remove();
                    $alertContainer.prepend(
                        '<p class="assigned-alert" style="color:#ef4444; padding: 12px; margin-bottom: 12px; border-radius: 6px; background: rgba(239,68,68,0.1);">Error: Seleccione una sede válida</p>'
                    );
                    setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                    return;
                }

                // Si assigned_branch_id es NaN, tratarlo como 0
                if (isNaN($assigned_branch_id)) {
                    $assigned_branch_id = 0;
                }

                // Verificar que sea diferente
                if ($assigned_branch_id === $branch_id) {
                    console.info("DEBUG: La rama seleccionada es igual a la actual");
                    let $alertContainer = $modal.length ? $modal.find(".fbm-secondary-actions") : $parent;
                    $(".assigned-alert").remove();
                    $alertContainer.prepend(
                        '<p class="assigned-alert" style="color:#f59e0b; padding: 12px; margin-bottom: 12px; border-radius: 6px; background: rgba(245,158,11,0.1);">Seleccione una sede diferente para transferir</p>'
                    );
                    setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                    return;
                }

                // Enviar AJAX para transferir
                console.log("DEBUG: Enviando AJAX para transferencia", {
                    action: "order_branch_transfer_action",
                    branch_id: $branch_id,
                    orderId: $orderId
                });

                // Log de foodbook object
                console.log("DEBUG: foodbookobj disponible", {
                    ajaxurl_existe: typeof foodbookobj !== "undefined" && foodbookobj.ajaxurl,
                    security_existe: typeof foodbookobj !== "undefined" && foodbookobj.ajaxSecurity
                });

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "order_branch_transfer_action",
                        branch_id: $branch_id,
                        orderId: $orderId,
                        security: foodbookobj.ajaxSecurity
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        console.log("DEBUG: AJAX enviando request", {
                            url: foodbookobj.ajaxurl,
                            action: "order_branch_transfer_action",
                            branch_id: $branch_id,
                            orderId: $orderId
                        });
                    },
                    success: function (res) {
                        console.log("===== DEBUG: AJAX SUCCESS =====", res);
                        console.log("DEBUG: Response success?", res.success);
                        console.log("DEBUG: Response type", typeof res);
                        console.log("DEBUG: Response keys", Object.keys(res));
                        $(".assigned-alert").remove();

                        if (res.success == true) {
                            console.log("DEBUG: Transferencia exitosa");
                            $(".fb_close_modal").click();
                            $("#datable-row-id-" + $orderId).remove();

                            if (
                                $that.lastButtonClicked ==
                                "admin-order-date-filter"
                            ) {
                                $that.orderStatistics(
                                    $("#admin-order-date-picker").data(
                                        "getdate"
                                    )
                                );
                                $that.notificationCount(
                                    $("#admin-order-date-picker").data(
                                        "getdate"
                                    )
                                );
                            } else if (
                                $that.lastButtonClicked ==
                                "admin-current-orders"
                            ) {
                                var today = new Date().toLocaleDateString(
                                    "en-US",
                                    {
                                        month: "numeric",
                                        day: "numeric",
                                        year: "numeric",
                                    }
                                );
                                $that.orderStatistics(today);
                                $that.notificationCount(today);
                            }

                            let $alertContainer = $modal.length ? $modal.find(".fbm-secondary-actions") : $parent;
                            $alertContainer.prepend(
                                '<p class="assigned-alert" style="color:#22c55e; padding: 12px; margin-bottom: 12px; border-radius: 6px; background: rgba(34,197,94,0.1);">' +
                                    (foodbookobj.get_text && foodbookobj.get_text.Order_transfer_success ? foodbookobj.get_text.Order_transfer_success : "Pedido transferido exitosamente") +
                                    "</p>"
                            );
                            setTimeout(function() { $(".assigned-alert").remove(); }, 3000);

                            $("#assigned-branch-id-" + $orderId).val($branch_id);
                            $that.repopulateDeliveryBoySelect($branch_id, $orderId);
                        } else {
                            console.error("DEBUG: Transferencia fallida - servidor retornó error");
                            let $alertContainer = $modal.length ? $modal.find(".fbm-secondary-actions") : $parent;
                            $alertContainer.prepend(
                                '<p class="assigned-alert" style="color:#ef4444; padding: 12px; margin-bottom: 12px; border-radius: 6px; background: rgba(239,68,68,0.1);">' +
                                    (foodbookobj.get_text && foodbookobj.get_text.Order_transfer_failed ? foodbookobj.get_text.Order_transfer_failed : "Error al transferir el pedido") +
                                    "</p>"
                            );
                            setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("===== DEBUG: AJAX ERROR =====", {
                            status: status,
                            error: error,
                            responseText: xhr.responseText,
                            statusCode: xhr.status,
                            statusText: xhr.statusText,
                            responseJSON: xhr.responseJSON
                        });

                        // Log adicional del contenido de error
                        try {
                            let errorJSON = JSON.parse(xhr.responseText);
                            console.error("DEBUG: Error JSON parseado", errorJSON);
                        } catch(e) {
                            console.error("DEBUG: No se pudo parsear respuesta como JSON", xhr.responseText);
                        }

                        $(".assigned-alert").remove();
                        let $alertContainer = $modal.length ? $modal.find(".fbm-secondary-actions") : $parent;
                        $alertContainer.prepend(
                            '<p class="assigned-alert" style="color:#ef4444; padding: 12px; margin-bottom: 12px; border-radius: 6px; background: rgba(239,68,68,0.1);">Error de conexión: ' + status + ' - ' + error + '</p>'
                        );
                        setTimeout(function() { $(".assigned-alert").remove(); }, 3000);
                    }
                });
            });
        },
        orderStatistics: function (
            optionalDate = null,
            optionalParameter = null
        ) {

            let $date =
                optionalDate ||
                $(document).find("#admin-order-date-picker").data("getdate") ||
                $(document).find(".order-date[data-getdate]").first().data("getdate");

            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "order_statistic_action",
                    date: $date,
                    optionalParameter: JSON.stringify(optionalParameter),
                    security: foodbookobj.ajaxSecurity
                },
                dataType: 'json',
                success: function (res) {
                    if (res && res.data) {
                        $.each(res.data, function (index, item) {
                            $(document)
                                .find("." + index + "-total_count")
                                .text(item.total_count);
                            $(document)
                                .find("." + index + "-total_value")
                                .html(item.total_value);
                        });
                    } else {
                        console.warn("FoodBook: orderStatistics returned empty data", res);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("FoodBook: orderStatistics AJAX error", error);
                },
            });
        },
        deliveryType: function () {
            //
            if (foodbookobj.delivery_options != "all") {
                localStorage.setItem(
                    "fb_delivery_type",
                    foodbookobj.delivery_options
                );
            }

            //
            let $getAddressArea = $(document).find(
                    ".fb-checkout-availability-checker-wrapper"
                ),
                $hideAvailabilityChecker = $(".fb_modal_content").find(
                    ".hide-availability-checker"
                ),
                $dTypePickup = $(".delivery-type-pickup"),
                $dTypeDelivery = $(".delivery-type-delivery"),
                $dTypeInRestaurant = $(".delivery-type-in-restaurant"),
                $tableNumbers = $(".table-numbers-list-wrapper"),
                $fbAbilityStatus = localStorage.getItem("fbAbilityStatus"),
                deliveryType = localStorage.getItem("fb_delivery_type");

            //
            if (deliveryType == "Pickup" || deliveryType == "pickup") {
                $getAddressArea.hide();
                $hideAvailabilityChecker.hide();
                $dTypePickup.attr("checked", true);
                //
                if (
                    foodbookobj.is_active_location &&
                    !foodbookobj.is_checkout
                ) {
                    a.emptyOrderStartButton();
                    a.orderStartButton();
                }
            } else if (deliveryType == "In-Restaurant") {
                $getAddressArea.hide();
                $hideAvailabilityChecker.hide();
                $dTypeInRestaurant.attr("checked", true);
                $tableNumbers.show();
                if (
                    foodbookobj.is_active_location &&
                    !foodbookobj.is_checkout
                ) {
                    a.emptyOrderStartButton();
                    a.orderStartButton();
                }
            } else {
                $dTypeDelivery.attr("checked", true);
            }

            // On change event of delivery type
            $("[name='fb_delivery_options']").on("click", function (e) {
                let $getValue = $(this).val(),
                    $fbAbilityStatus = localStorage.getItem("fbAbilityStatus");

                // Set delivery type in local storage
                localStorage.setItem("fb_delivery_type", $getValue);

                if ($getValue == "Pickup") {
                    $getAddressArea.hide();
                    $hideAvailabilityChecker.hide();
                    $(".fb-availability-check-result > p").hide();
                    $(".fb_modal_content")
                        .find(".fb-availability-check-buton")
                        .hide();
                    $tableNumbers.hide();
                    // if deactivate Modal Location Checker
                    if (
                        foodbookobj.is_active_location &&
                        !foodbookobj.is_checkout
                    ) {
                        a.emptyOrderStartButton();
                        a.orderStartButton();
                    }
                } else if ($getValue == "In-Restaurant") {
                    $getAddressArea.hide();
                    $hideAvailabilityChecker.hide();
                    $(".fb-availability-check-result > p").hide();
                    $(".fb_modal_content")
                        .find(".fb-availability-check-buton")
                        .hide();
                    $tableNumbers.show();
                    // if deactivate Modal Location Checker
                    if (
                        foodbookobj.is_active_location &&
                        !foodbookobj.is_checkout
                    ) {
                        a.emptyOrderStartButton();
                        a.orderStartButton();
                    }
                } else {
                    $getAddressArea.show();
                    $hideAvailabilityChecker.show();
                    $tableNumbers.hide();
                    //
                    if (foodbookobj.is_active_location) {
                        a.emptyOrderStartButton();
                        $(".fb-availability-check-buton").show();
                    }
                }

                //
                if (foodbookobj.is_checkout) {
                    let data = {
                        action: "update_order_review_action",
                        security: wc_checkout_params.update_order_review_nonce,
                        post_data: $("form.checkout").serialize(),
                    };

                    jQuery.post(foodbookobj.ajaxurl, data, function (response) {
                        $("body").trigger("update_checkout");
                    });
                }
            });
        },
        newOrderNotification: function () {
            let time = foodbookobj.page_auto_reload_time,
                text = foodbookobj.get_text.new_order_placed,
                $this = this;

            let $audio =
                '<audio autoplay><source src="' +
                foodbookobj.notification_audio +
                '" type="audio/mpeg"></audio>';

            let stopAudioLoop = 0;

            setInterval(function () {
                setTimeout(function () {
                    $(document)
                        .find(".fb-admin-order-push-notification-inner")
                        .slideUp("slow", function () {
                            $(this).parent().remove();
                        });
                }, 4000);
                var today = new Date().toLocaleDateString("en-US", {
                    month: "numeric",
                    day: "numeric",
                    year: "numeric",
                });

                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "new_order_push_notification_action",
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        //
                        if (res != 0) {
                            let audioHtml = "";

                            if (stopAudioLoop < res || stopAudioLoop > res) {
                                //
                                if (
                                    foodbookobj.noti_audio_loop != "yes" &&
                                    stopAudioLoop < res
                                ) {
                                    audioHtml = $audio;
                                }

                                if (
                                    today ==
                                        $("#admin-order-date-picker").data(
                                            "getdate"
                                        ) &&
                                    ($this.lastButtonClicked ==
                                        "admin-order-date-filter" ||
                                        $this.lastButtonClicked ==
                                            "admin-current-orders" ||
                                        $this.lastButtonClicked ==
                                            "admin-delivery-date-filter")
                                ) {
                                    //
                                    if (stopAudioLoop > 0 || res == 1) {
                                        // update Branch Manager Data
                                        $this.ajaxBranchManager();
                                    }
                                } else if (
                                    $this.lastButtonClicked ==
                                    "admin-all-pre-order"
                                ) {
                                    $(document)
                                        .find(".preorder-date-filter")
                                        .click();
                                }

                                stopAudioLoop = res;
                            }

                            // Audio loop active
                            if (foodbookobj.noti_audio_loop == "yes") {
                                audioHtml = $audio;
                            }

                            $("body").append(
                                '<div class="fb-admin-order-push-notification"><div class="fb-admin-order-push-notification-inner" >' +
                                    audioHtml +
                                    "<p>" +
                                    res +
                                    " " +
                                    text +
                                    "</p></div></div>"
                            );

                            $(document)
                                .find(".fb-admin-order-push-notification-inner")
                                .fadeIn("slow");
                        }
                        //
                        if (res == 0) {
                            stopAudioLoop = 0;
                        }
                    },
                });
            }, time + "000");
        },
        ajaxBranchManager: function () {
            let $this = this,
                $date = $(document).find(".order-date").data("getdate");
            
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "branch_manager_data_action",
                    managertype: foodbookobj.managerType,
                    date: $date,
                    security: foodbookobj.ajaxSecurity
                },
                beforeSend: function () {
                    $this.preloader();
                },
                success: function (res) {
                    $(document).find(".foodbook-manager-data").html(res);

                    setTimeout(function () {
                        $this.updateOnEvent();
                    }, 600);
                },
            });
        },
        updateOnEvent: function (optionalParameter = null) {
            let $this = this;
            // update order status
            $this.orderStatistics(null, optionalParameter);
            // update order status notification number
            $this.notificationCount(null, optionalParameter);

            // update Data table
            $this.dataTable();
        },
        preloader: function () {
            $(".foodbook-manager-data").html(
                '<div class="foodbook-loader"></div>'
            );
        },
    }; //

    // Init admin object
    $(document).ready(function () {
        admin.init();
    });

    /**
     * Tips handeler
     *
     */

    tips = {
        init: function () {
            /*let $this = this;
            $this.tbleNumberEvent();
            $this.checkoutTableActive();
            $this.deliveryTypeInRestaurantEvent();*/
        },

        tbleNumberEvent: function () {
            var $checkedTable = this.getStorageTableNumbers();

            $(document).on(
                "click",
                ".fb-inrestaurant-table-number",
                function (e) {
                    let $this = $(this);

                    if ($this.is(":checked")) {
                        $checkedTable.push($this.val());
                    } else if ($this.is(":not(:checked)")) {
                        var index = $checkedTable.indexOf($this.val());
                        if (index !== -1) {
                            $checkedTable.splice(index, 1);
                        }
                    }

                    localStorage.setItem(
                        "inrestaurant_table_numbers",
                        $checkedTable
                    );
                }
            );
        },
        checkoutTableActive: function () {
            let $getNumbers = this.getStorageTableNumbers();

            $.each($getNumbers, function (key, item) {
                $('[value="' + item + '"]').attr("checked", true);
            });
        },
        getStorageTableNumbers: function () {
            let $getTable = localStorage.getItem("inrestaurant_table_numbers");
            return $getTable !== null ? $getTable.split(",") : [];
        },
        deliveryTypeInRestaurantEvent: function () {
            let deliveryType = localStorage.getItem("fb_delivery_type"),
                $dtw = $(".fb-delivery-time-wrapper"),
                $dso = $(".delivery-schedule-options"),
                $dpo = $(".dp-date-wrapper");

            if (deliveryType == "In-Restaurant") {
                $dtw.hide();
                $dso.hide();
                $dpo.hide();
            }

            // On change event of delivery type
            $("[name='fb_delivery_options']").on("click", function (e) {
                let $getValue = $(this).val();

                if ($getValue == "In-Restaurant") {
                    $dtw.hide();
                    $dso.hide();
                    $dpo.hide();
                } else {
                    $dtw.show();
                    $dso.show();
                }
            });
        },
    };

    /**
     * Location Finder
     */

    LocationFinder = {
        init: function () {
            // Hooked onload events
            this.onloadInit();

            // Check checkout page
            if (foodbookobj.is_checkout) {
                this.checkoutPageAvailabilityCheck();
                this.chekoutPageAddCookieAddress();
                this.zipCode();

                // Restaurant table number
                if (foodbookobj.is_active_inrestaurant) {
                    let selectedBranch =
                        localStorage.getItem("fb_selected_branch");
                    this.restaurantTableNumber(selectedBranch);
                }
            }

            // check multi branch and check out page
            if (!foodbookobj.is_multi_branch && !foodbookobj.is_checkout) {
                localStorage.removeItem("inrestaurant_table_numbers");
            }

            // Check Multi brunch
            if (foodbookobj.is_multi_branch) {
                this.multiBranchLocationCheckoutEvent();
                this.multiBranchLocationCheckoutOnload();
                this.modalBranchChangeEvent();
            }
            this.clearLocationFromCookie();
            this.handleAddressInformationClick();
            var that = this;
            $(window).on("resize", function () {
                that.updateAddressClasses();
            });
        },
        onloadInit: function () {
            //
            this.locationAvailabilityCheck();
            this.handlePickupOrderBtnClick();
            //
            this.locateMe();
            // get restaurant Table Number by ajax
            if (
                !foodbookobj.is_multi_branch &&
                foodbookobj.is_active_inrestaurant
            ) {
                this.restaurantTableNumber("");
            }
        },
        zipCode: function () {
            // Option Activation check
            if ("yes" != foodbookobj.is_availability_checker_active) {
                return;
            }

            let zip = localStorage.getItem("fbcustomerzip"),
                $deliveryType = localStorage.getItem("fb_delivery_type"),
                $AbilityStatus = localStorage.getItem("fbAbilityStatus");

            //
            if (zip) {
                $('[name="billing_postcode"]').val(zip);
                $('[name="shipping_postcode"]').val(zip);
            }
        },
        getSetPosition: function (position) {
            if ("undefined" == typeof position) {
                return;
            }

            $.ajax({
                type: "post",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "client_location_action",
                    lat: position.coords.latitude,
                    long: position.coords.longitude,
                    accuracy: position.coords.accuracy,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $('[name="billing_address_1"]').val(res);
                    $('[name="shipping_address_1"]').val(res);
                    $(".pac-input").val(res);
                },
            });
        },
        positionErrorHandler: function (err) {
            //alert('Location not found');
        },
        modalBranchChangeEvent: function () {
            let $that = this;

            $('[name="fb_pickup_branch"]').on("change", function () {
                let $getBranchId = $(this).val();
                localStorage.setItem("fb_selected_branch", $getBranchId);

                let branchLocation = $(this)
                    .find('option[value="' + $getBranchId + '"]')
                    .text();
                $that.updateBranchInfromationInCookie(
                    branchLocation,
                    $getBranchId
                );

                let deliveryType = localStorage.getItem("fb_delivery_type");

                localStorage.removeItem("inrestaurant_table_numbers");

                // if deactivate Modal Location Checker
                if (!foodbookobj.is_checkout) {
                    if (
                        !foodbookobj.is_active_location ||
                        deliveryType == "Pickup" ||
                        deliveryType == "pickup" ||
                        deliveryType == "In-Restaurant"
                    ) {
                        a.emptyOrderStartButton();
                        a.orderStartButton();
                    }
                }
                // Check checkout page
                if (foodbookobj.is_checkout) {
                    i.holyDayCheck();

                    $("#fb_delivery_date").change();
                    // if pre order not active
                    if (!foodbookobj.is_pre_order_active) {
                        i.conditionalTimeSelectBox();
                    }
                }

                // Change location ability status when change branch
                if ("yes" == foodbookobj.is_availability_checker_active) {
                    localStorage.setItem("fbAbilityStatus", "no");
                    $(".fb-checkout-status-inner").fadeOut();
                }
                //
                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "get_branch_location_by_id_action",
                        branchId: $getBranchId,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        let $data = JSON.parse(res),
                            $html = "";

                        if ($data.type == "zip") {
                            $html =
                                "<p>" +
                                foodbookobj.get_text.location_zip_code +
                                '</p><div class="zip-codes">';
                            $.each($data.zipcode, function (key, item) {
                                $html +=
                                    '<label for="zipcode' +
                                    item +
                                    '">' +
                                    '<input id="zipcode' +
                                    item +
                                    '" class="fb-availability-check" type="radio" value="' +
                                    item +
                                    '" name="zipcode">' +
                                    "<span>" +
                                    item +
                                    "</span></label>";
                            });
                            $html += "</div>";
                            $(".zip-code-list").html($html);
                        } else {
                            $('[name="branch_address"]').val($data.address);
                        }
                        i.selectedBranchSetCheckout();
                        i.selectedZipCodeSetCheckout();
                    },
                });

                // Restaurant table number
                if (foodbookobj.is_active_inrestaurant) {
                    $that.restaurantTableNumber($getBranchId);
                }
            });
        },
        getSelectedDliveryTypeText: function () {
            let selectedRadio = $('input[name="fb_delivery_options"]:checked');
            let selectedValue = selectedRadio.val();
            return selectedValue; //selectedValue
        },
        handlePickupOrderBtnClick: function () {
            let $thisObj = this;
            $(document).on("click", "#pickup_start_order_btn", function (e) {
                $thisObj.writeLocationToCookie(
                    $('.fb_modal [name="visitor_location"]').val(),
                    $(
                        '.fb_modal [name="fb_pickup_branch"] option:selected'
                    ).text(),
                    $(
                        ".fb_modal .zip-codes .active .fb-availability-check"
                    ).val(),
                    $(
                        '.fb_modal input[name="fb_delivery_options"]:checked'
                    ).val(),
                    $(
                        '.fb_modal [name="fb_pickup_branch"] option:selected'
                    ).val()
                );
            });
            $(document).on(
                "click",
                ".fb_modal_location  .fb_close_modal",
                function (e) {
                    $thisObj.writeLocationToCookie(
                        $('.fb_modal [name="visitor_location"]').val(),
                        $(
                            '.fb_modal [name="fb_pickup_branch"] option:selected'
                        ).text(),
                        $(
                            ".fb_modal .zip-codes .active .fb-availability-check"
                        ).val(),
                        $(
                            '.fb_modal input[name="fb_delivery_options"]:checked'
                        ).val(),
                        $(
                            '.fb_modal [name="fb_pickup_branch"] option:selected'
                        ).val()
                    );
                }
            );
        },
        locationAvailabilityCheck: function () {
            let $thisObj = this;
            $(document).on("click", ".fb-availability-check", function (e) {
                e.preventDefault();

                let $that = $(this),
                    $wrapperSelector = $that.closest(
                        ".fb-ability-checker-form-wrapper"
                    ),
                    $is_shortcode = $that.closest(
                        ".ability-checker-shortcode-form"
                    ),
                    $branchLocation = $($wrapperSelector)
                        .find('[name="branch_address"]')
                        .val(),
                    $visitorLocation = $($wrapperSelector)
                        .find('[name="visitor_location"]')
                        .val(),
                    $zipcode = $that.val(),
                    $checkoutPageBranchId = $(
                        '[name="fb_pickup_branch"]'
                    ).val(),
                    $branchId = $($wrapperSelector)
                        .find('[name="fb_pickup_branch"]')
                        .val(),
                    $resultShow = $(".fb-availability-check-result"),
                    $getBranchId = !foodbookobj.is_checkout
                        ? $branchId
                        : $checkoutPageBranchId;

                //

                $(".active").removeClass("active");
                $that.parent().addClass("active");

                // Ajax
                $.ajax({
                    type: "POST",
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: "location_availability_check_action",
                        branchId: $getBranchId,
                        branchLocation: $branchLocation,
                        visitorLocation: $visitorLocation,
                        zipcode: $zipcode,
                        security: foodbookobj.ajaxSecurity
                    },
                    beforeSend: function () {
                        $resultShow.html(a.lodingMarkup()).fadeIn("slow");
                    },
                    success: function (res) {
                        let r = JSON.parse(res);

                        // Store error status
                        if (r.status == "error") {
                            localStorage.setItem("fbAbilityStatus", "no");
                        } else {
                            localStorage.setItem("fbAbilityStatus", "yes");
                        }
                        //
                        $resultShow.fadeOut("slow");
                        $resultShow.html("<p>" + r.msg + "</p>").fadeIn("slow");
                        // is checkout page
                        if (foodbookobj.is_checkout) {
                            $(".fb-checkout-status-inner").text(r.msg);
                            // Address
                            if ($visitorLocation) {
                                $('[name="billing_address_1"]').val(
                                    $visitorLocation
                                );
                                $('[name="shipping_address_1"]').val(
                                    $visitorLocation
                                );
                            }
                            // Zip Code
                            if ($zipcode) {
                                $('[name="billing_postcode"]').val($zipcode);
                                $('[name="shipping_postcode"]').val($zipcode);
                            }
                        }
                        // is not checkout page
                        if (r.status == "success" && !foodbookobj.is_checkout) {
                            if (!$is_shortcode.length) {
                                // check shortcode form

                                if (foodbookobj.is_location_type_address) {
                                    $that
                                        .addClass("fb_close_modal")
                                        .removeClass("fb-availability-check")
                                        .text(foodbookobj.get_text.start_order);
                                } else {
                                    $(".fb-availability-check-result").append(
                                        '<div class="fb-availability-check-buton"><button class="fb_close_modal fb_btn_fill">' +
                                            foodbookobj.get_text.start_order +
                                            "</button></div>"
                                    );
                                }
                            }
                        }

                        // Store zipcode
                        if (!foodbookobj.is_location_type_address && $zipcode) {
                            localStorage.setItem("fbcustomerzip", $zipcode);
                        }

                        // Update checkout order review
                        if (foodbookobj.is_checkout) {
                            let data = {
                                action: "update_order_review_action",
                                security:
                                    wc_checkout_params.update_order_review_nonce,
                                post_data: $("form.checkout").serialize(),
                            };

                            jQuery.post(
                                foodbookobj.ajaxurl,
                                data,
                                function (response) {
                                    $("body").trigger("update_checkout");
                                }
                            );
                        }
                    },
                });
            });
        },

        updateLocationMarkup: function (
            visitorLocation = null,
            branchLocation = null,
            zipcode = null,
            deliveryTypeText = null,
            branchId = null,
            show = true
        ) {
            //alert(visitorLocation);
            $("#visitor-address").empty();
            $("#restaurant-address").empty();
            $("#zipcode-address").empty();
            $("#delivery-type").empty();

            $("#visitor-address").html(visitorLocation);
            $("#restaurant-address").html(branchLocation);
            $("#zipcode-address").html(zipcode);
            $("#delivery-type").html(deliveryTypeText);

            $("#visitor-address-entry").addClass("fb-address-entry-hidden");
            $("#restaurant-address-entry").addClass("fb-address-entry-hidden");
            $("#zipcode-address-entry").addClass("fb-address-entry-hidden");
            $("#delivery-type-entry").addClass("fb-address-entry-hidden");
            var showZipCode = false;

            if (
                !foodbookobj.is_location_type_address &&
                deliveryTypeText == foodbookobj.get_text.delivery_label
            ) {
                showZipCode = true;
            }

            if (
                visitorLocation &&
                deliveryTypeText == foodbookobj.get_text.delivery_label
            )
                $("#visitor-address-entry").removeClass(
                    "fb-address-entry-hidden"
                );
            if (branchLocation && foodbookobj.is_multi_branch)
                $("#restaurant-address-entry").removeClass(
                    "fb-address-entry-hidden"
                );
            if (zipcode && showZipCode)
                $("#zipcode-address-entry").removeClass(
                    "fb-address-entry-hidden"
                );
            if (deliveryTypeText)
                $("#delivery-type-entry").removeClass(
                    "fb-address-entry-hidden"
                );

            if (deliveryTypeText) {
                $("#fb-address-information").removeClass(
                    "fb-address-information-hidden"
                );
                $(".fb_food_item_list_header .get_product_by_branch").css(
                    "display",
                    "none"
                );
            } else {
                $("#rb-address-information ").addClass(
                    "rb-address-information-hidden"
                );
                $(".fb_food_item_list_header .get_product_by_branch").css(
                    "display",
                    "block"
                );
            }
        },
        mayHideBranchSelector: function () {
            if (foodbookobj.is_multi_branch) {
                $(".fb_section_title .get_product_by_branch").hide();
            }
        },
        updateLocationMarkupFomCookie: function () {
            let $thisObj = this;
            let cookies = document.cookie.split("; ");
            let sitename = foodbookobj.sitename.replaceAll("-", "_"); // Ensure consistency with cookie naming

            const getCookie = (name) => {
                let key = name + "_" + sitename;
                let cookie = cookies.find((row) => row.startsWith(key + "="));
                return cookie ? decodeURIComponent(cookie.split("=")[1]) : null;
            };

            var visitorLocation = getCookie("visitorLocation"),
                branchLocation = getCookie("branchLocation"),
                zipcode = getCookie("zipcode"),
                deliveryTypeText =
                    getCookie("deliveryTypeText") == "Pickup" ||
                    getCookie("deliveryTypeText") == "Pickup by me"
                        ? foodbookobj.get_text.pickup_label
                        : getCookie("deliveryTypeText"),
                branchId = getCookie("branchId");

            $thisObj.updateLocationMarkup(
                visitorLocation,
                branchLocation,
                zipcode,
                deliveryTypeText,
                branchId,
                true
            );
            $thisObj.mayHideBranchSelector();
        },
        setLocationCookie: function (name, value) {
            let $thisObj = this,
                days = 3,
                date = new Date(),
                sitename = foodbookobj.sitename.replaceAll("-", "_"),
                cookiePath = "; path=/; Secure;"; // Scope the cookie to the specific path
            date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000); // Scope the cookie to the specific path
            let expires = "; expires=" + date.toUTCString();
            //console.log(value);
            if (value) {
                document.cookie =
                    name +
                    "_" +
                    sitename +
                    "=" +
                    encodeURIComponent(value) +
                    expires +
                    cookiePath;
            } else {
                LocationFinder.clearCookie(name);
            }
        },
        writeLocationToCookie: function (
            visitorLocation,
            branchLocation,
            zipcode,
            deliveryTypeText,
            branchId
        ) {
            let $thisObj = this;
            $thisObj.setLocationCookie("visitorLocation", visitorLocation);
            $thisObj.setLocationCookie("branchLocation", branchLocation);
            $thisObj.setLocationCookie("zipcode", zipcode);
            $thisObj.setLocationCookie("deliveryTypeText", deliveryTypeText);
            $thisObj.setLocationCookie("branchId", branchId);
            $thisObj.updateLocationMarkupFomCookie();
        },
        updateBranchInfromationInCookie: function (branchLocation, branchId) {
            let $thisObj = this;
            if (!branchId) branchLocation = "";
            $thisObj.setLocationCookie("branchLocation", branchLocation);
            $thisObj.setLocationCookie("branchId", branchId);
            $thisObj.updateLocationMarkupFomCookie();
        },
        updateDeliveryTypeTextInCookie: function (deliveryTypeText) {
            let $thisObj = this;
            console.log(localStorage.getItem("fbcustomerzip"));
            $thisObj.setLocationCookie("deliveryTypeText", deliveryTypeText);
            $thisObj.updateLocationMarkupFomCookie();
        },
        updateZipCodeInCookie: function (zipcode) {
            let $thisObj = this;

            $thisObj.setLocationCookie("zipcode", zipcode);
            $thisObj.updateLocationMarkupFomCookie();
        },
        restaurantTableNumber: function ($getBranchId) {
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "get_branch_table_number",
                    branchId: $getBranchId,
                    security: foodbookobj.ajaxSecurity
                },
                beforeSend: function () {
                    $(".table-numbers-list-wrapper").html(
                        "<p>Loading......</p>"
                    );
                },
                success: function (res) {
                    let $data = JSON.parse(res),
                        $html = "";

                    if ($data.length) {
                        if (foodbookobj.is_checkout) {
                            $html +=
                                '<label for="fb_delivery_type" class="fb_input_label fb_mb_0">' +
                                foodbookobj.get_text.table_number_label +
                                '<span class="fb-required">*</span></label>';
                        } else {
                            $html +=
                                '<p class="table-numbers-list-label">' +
                                foodbookobj.get_text.table_number_label +
                                "</p>";
                        }

                        $html += '<div class="table-numbers">';
                        $.each($data, function (key, item) {
                            $html +=
                                '<label for="inrestaurant_table' +
                                key +
                                '"><input id="inrestaurant_table' +
                                key +
                                '" class="fb-inrestaurant-table-number" type="checkbox" value="' +
                                item +
                                '" name="fb_inrestaurant_table[]"><span>' +
                                item +
                                "</span></label>";
                        });

                        $html += "</div>";
                    } else {
                        $html += "Not found restaurant table number.";
                    }
                    $(".table-numbers-list-wrapper").html($html);
                },
                complete: function () {
                    tips.tbleNumberEvent();
                    tips.deliveryTypeInRestaurantEvent();

                    // Checkout page onload selected table check
                    if (foodbookobj.is_checkout) {
                        tips.checkoutTableActive();
                    }
                },
            });
        },
        clearCookie: function (name) {
            let cookiePath = "; path=/; Secure;",
                expiredDate = "Thu, 01 Jan 1970 00:00:00 UTC",
                sitename = foodbookobj.sitename.replaceAll("-", "_");
            document.cookie =
                name +
                "_" +
                sitename +
                "=; expires=" +
                expiredDate +
                cookiePath;
        },
        clearLocationFromCookie: function () {
            let $thisObj = this;
            $(document).on("click", "#fb_clear_your_address", function (e) {
                let cookiePath = "; path=/; Secure;"; // Ensure the same path used when setting cookies
                const expiredDate = "Thu, 01 Jan 1970 00:00:00 UTC"; // Expire date to delete cookies

                $thisObj.clearCookie("visitorLocation");
                $thisObj.clearCookie("branchLocation");
                $thisObj.clearCookie("zipcode");
                $thisObj.clearCookie("deliveryTypeText");
                $thisObj.clearCookie("branchId");
                location.reload(true);
            });
        },
        checkoutPageAvailabilityCheck: function () {
            $(document).on(
                "click",
                ".fb-show-availability-check-modal",
                function (e) {
                    e.preventDefault();
                    $(
                        ".fb-checkout-delivery-availability-checker"
                    ).slideToggle();
                }
            );
        },
        locateMe: function () {
            let $that = this;
            $(document).on("click", ".fb-locate-me", function () {
                navigator.geolocation.getCurrentPosition(
                    $that.getSetPosition,
                    $that.positionErrorHandler
                );
            });
        },
        multiBranchLocationCheckoutOnload: function () {
            let t = $('[name="fb_pickup_branch"]').val();
            this.multiBranchLocationCheckoutAjax(t);
        },
        multiBranchLocationCheckoutEvent: function () {
            let $that = this;
            $('[name="fb_pickup_branch"]').on("change", function () {
                $that.multiBranchLocationCheckoutAjax($(this).val());
            });
        },
        multiBranchLocationCheckoutAjax: function (id) {
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "get_branch_location_action",
                    branchId: id,
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $('[name="branch_location"]').val(res);

                    if (foodbookobj.is_checkout) {
                        $('[name="branch_address"]').val(res);
                    }
                },
            });
        },
        chekoutPageAddCookieAddress: function () {
            $.ajax({
                type: "POST",
                url: foodbookobj.ajaxurl,
                data: {
                    action: "visitor_address_from_cookie_action",
                    security: foodbookobj.ajaxSecurity
                },
                success: function (res) {
                    $('[name="billing_address_1"]').val(res);
                    $('[name="shipping_address_1"]').val(res);
                },
            });
        },
        handleAddressInformationClick: function () {
            // Toggle classes on click event
            $(document).on("click", "#fb-address-information", function () {
                if ($(window).width() <= 760) {
                    // If screen size <= 760px, toggle minimized class
                    $(this).toggleClass("fb-address-information-minimized");
                    $("#fb_clear_your_address").toggleClass(
                        "fb_clear_your_address-minimized"
                    );
                    $("#delivery-type-entry").toggleClass(
                        "fb-address-entry-minimized"
                    );
                    $("#restaurant-address-entry").toggleClass(
                        "fb-address-entry-minimized"
                    );
                    $("#visitor-address-entry").toggleClass(
                        "fb-address-entry-minimized"
                    );
                    $("#zipcode-address-entry").toggleClass(
                        "fb-address-entry-minimized"
                    );
                    $("#marker-tab").toggleClass("marker-tab-minimized");
                }
            });
        },
        updateAddressClasses: function () {
            if ($(window).width() <= 760) {
                $("#fb-address-information").addClass(
                    "fb-address-information-minimized"
                );
                $("#fb_clear_your_address").addClass(
                    "fb_clear_your_address-minimized"
                );
                $("#delivery-type-entry").addClass(
                    "fb-address-entry-minimized"
                );
                $("#restaurant-address-entry").addClass(
                    "fb-address-entry-minimized"
                );
                $("#visitor-address-entry").addClass(
                    "fb-address-entry-minimized"
                );
                $("#zipcode-address-entry").addClass(
                    "fb-address-entry-minimized"
                );
                $("#marker-tab").addClass("marker-tab-minimized");
            }
            /*else {                
            $('#fb-address-information').addClass('fb-address-information-regular').removeClass('fb-address-information-minimized');
        }*/
        },
    };

    try {
        LocationFinder.init();
    } catch (e) {
        console.warn("FoodBook: LocationFinder.init() failed", e);
    }

    // Expose only the required methods
    try {
        foodBookApp.i = {
            getProducts: i.getProducts.bind(i),
        };

        foodBookApp.a = {
            invoicePrint: a.invoicePrint.bind(a),
        };
    } catch (e) {
        console.warn("FoodBook: foodBookApp exposure failed", e);
    }

    $('.user-profile-icon').on('click', function () {
        $('.profile-menu').toggleClass('show');
    } )



})(jQuery);
