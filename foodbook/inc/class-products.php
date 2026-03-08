<?php
namespace FoodBook;
/**
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */


class Products
{

    function __construct()
    {

        add_action('wp_ajax_woo_products_view', [$this, 'productQuery']);
        add_action('wp_ajax_nopriv_woo_products_view', [$this, 'productQuery']);

        add_action('wp_ajax_woo_product_byid', [$this, 'getProductById']);
        add_action('wp_ajax_nopriv_woo_product_byid', [$this, 'getProductById']);

        add_action('wp_ajax_woo_product_reviews_byid', [$this, 'getProductReviewsByid']);
        add_action('wp_ajax_nopriv_woo_product_reviews_byid', [$this, 'getProductReviewsByid']);

        add_action('wp_ajax_woo_fb_ajax_add_to_cart', [$this, 'wooAjaxAddToCart']);
        add_action('wp_ajax_nopriv_woo_fb_ajax_add_to_cart', [$this, 'wooAjaxAddToCart']);

        add_action('wp_ajax_woo_cart_items', [$this, 'getCartItems']);
        add_action('wp_ajax_nopriv_woo_cart_items', [$this, 'getCartItems']);

        add_action('wp_ajax_woo_get_checkout_data', [$this, 'get_checkout_data']);
        add_action('wp_ajax_nopriv_woo_get_checkout_data', [$this, 'get_checkout_data']);

        add_action('wp_ajax_woo_order_place', [$this, 'order_place']);
        add_action('wp_ajax_nopriv_woo_order_place', [$this, 'order_place']);

        add_action('wp_ajax_woo_cart_item_remove', [$this, 'cart_item_remove']);
        add_action('wp_ajax_nopriv_woo_cart_item_remove', [$this, 'cart_item_remove']);

        add_action('wp_ajax_woo_add_discount', [$this, 'add_discount']);
        add_action('wp_ajax_nopriv_woo_add_discount', [$this, 'add_discount']);

        add_action('wp_ajax_woo_set_shipping_methods', [$this, 'set_shipping_methods']);
        add_action('wp_ajax_nopriv_woo_set_shipping_methods', [$this, 'set_shipping_methods']);

        add_action('wp_ajax_woo_get_variation_data', [$this, 'get_variation_data']);
        add_action('wp_ajax_nopriv_woo_get_variation_data', [$this, 'get_variation_data']);

        add_action('wp_ajax_woo_get_cart_count', [$this, 'getCartCount']);
        add_action('wp_ajax_nopriv_woo_get_cart_count', [$this, 'getCartCount']);

        add_action('wp_ajax_woo_mini_cart_qty_update', [$this, 'miniCartQtyUpdate']);
        add_action('wp_ajax_nopriv_woo_mini_cart_qty_update', [$this, 'miniCartQtyUpdate']);
    }

    public function getCartCount()
    {
        echo WC()->cart->get_cart_contents_count();
        exit;
    }

    public function args()
    {

        global $foodbookAttr;
        $options = get_option('foodbook_options');

        $catSlug = !empty($_POST['catSlug']) ? $_POST['catSlug'] : '';
        $catSlug = array_filter(explode(',', $catSlug));
        $taxonomy = !empty($_POST['taxonomy']) ? $_POST['taxonomy'] : '';
        $limit = !empty($options['product-limit']) ? $options['product-limit'] : '6';
        $orderBy = !empty($options['product-order-by']) ? $options['product-order-by'] : 'title menu_order'; // title menu_order, 'ID', 'name', 'type', 'rand', 'date', 'modified'
        $productShorting = !empty($options['product-order']) ? $options['product-order'] : 'DESC';
        $page = !empty($_POST['page']) ? $_POST['page'] : 1;
        $filter_key = !empty($_POST['filter_key']) ? $_POST['filter_key'] : '';
        $branchId = !empty($_POST['branch_id']) ? $_POST['branch_id'] : '';

        // Default Init
        $args = array(
            'limit' => esc_html($limit),
            'page' => esc_html($page),
            'status' => 'publish',
            'orderby' => esc_html($orderBy),
            'order' => esc_html($productShorting),
            'paginate' => true
        );

        // Order by price
        if ($args['orderby'] == 'orderby_price') {
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_price';
        }

        // add category slug
        if (!empty($catSlug) && $taxonomy != 'specialoffer') {
            $args['category'] = $catSlug;
        }

        // Add taxonomy term slug for tax query
        if (!empty($catSlug) && $taxonomy == 'specialoffer') {

            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'specialoffer',
                    'field' => 'slug',
                    'terms' => $catSlug
                ),
            );

        }

        // Exclude category
        if (!empty($options['exclude-category']) && is_array($options['exclude-category'])) {

            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'id',
                    'terms' => $options['exclude-category'],
                    'operator' => 'NOT IN'
                ),
            );

        }

        if (!empty($branchId)) {
            $args['product_by_branch'] = $branchId;
        }

        // Meta Query
        if ($filter_key && $filter_key != 'menu_order') {

            $filterKeys = ['price'];
            // unset meta meta_key when it is filter
            unset($args['meta_key']);

            if (in_array($filter_key, $filterKeys)) {
                $args['order'] = 'ASC';
            }

            //
            $args['orderby'] = 'meta_value';

            switch ($filter_key) {

                case 'rating':
                    $args['average_rating_product'] = 0.1;
                    break;
                case 'price':
                    $args['low_to_high_price'] = 0.1;
                    break;
                case 'price-desc':
                    $args['order'] = 'DESC';
                    $args['low_to_high_price'] = 0.1;
                    break;
                case 'popularity':
                    $args['total_sales_product'] = 1;
                    break;
            }

        }

        return $args;

    }

    public function productQuery()
    {

        $productMarkup = new Product_Layout();

        $options = get_option('foodbook_options');

        $column = !empty($_POST['col']) ? $_POST['col'] : '3';
        $layout = !empty($_POST['layout']) ? $_POST['layout'] : 'grid';

        $args = $this->args();

        $args = apply_filters("foodbook_apply_product_query_args", $args);

        $currentPage = $args['page'];

        $query = wc_get_products($args);

        $products = $query->products;

        ob_start();
        $product_query_result = "";
        if (!empty($products)):
            ob_start();
            $i = 0;
            echo '<div class="fb_row products-row-inner">';
            foreach ($products as $product):
                $i++;
                $imgId = $product->get_image_id();

                $imgUrl = wp_get_attachment_url(absint($imgId));

                if ($layout != 'grid') {
                    $product_query_result .= $productMarkup->product_layout_list($product, $options, $column, $imgUrl);
                } else {
                    $product_query_result .= $productMarkup->product_layout_grid($product, $options, $column, $imgUrl);
                }

            endforeach;
            echo '</div>';
            $product_query_result = apply_filters("foodbook_filter_product_query_result", $product_query_result);
            echo $product_query_result;
        endif;

        $max_num_pages = $query->max_num_pages;
        $should_show_pagination = $max_num_pages > 1;
        $should_show_pagination = apply_filters("foodbook_filter_should_show_pagination", $should_show_pagination);

        if ($should_show_pagination):
            ob_start();
            $showNumber = 5;

            ?>
            <div class="fb_row fb-pagination fb_w_100">
                <div class="fb_col_lg_12 fb_col_sm_12">
                    <div class="fb_pagination">
                        <ul class="fb_pagination_list">
                            <?php
                            for ($i = 1; $i <= $max_num_pages; $i++) {

                                $active = "";

                                if ($i == $currentPage) {
                                    $active = "active";
                                }

                                //
                                if ($i < $showNumber) {
                                    echo '<li data-page-number="' . esc_attr($i) . '" class="fb_pagination_list_item ' . esc_attr($active) . '">' . esc_html($i) . '</li>';
                                } else {
                                    //
                                    if ($i < $max_num_pages) {
                                        echo '<li data-page-number="' . esc_attr($i) . '" class="fb_pagination_list_item pagi-hide ' . esc_attr($active) . '">' . esc_html($i) . '</li>';
                                    }
                                }

                            }

                            //
                            if ($showNumber < $max_num_pages) {
                                echo '<li class="fb_pagination_list_item pagi-item-dot">.....</li>';
                                echo '<li data-page-number="' . esc_attr($max_num_pages) . '" class="fb_pagination_list_item pagi-last-item ' . esc_attr($active) . '">' . esc_html($max_num_pages) . '</li>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php

            $pagination_markup = ob_get_clean();
            $pagination_markup = apply_filters("foodbook_product_pagination_filter", $pagination_markup, $max_num_pages, $currentPage, $showNumber);
            echo $pagination_markup;
        endif;

        $product_query_result = ob_get_clean();
        ;
        $product_query_result = apply_filters("foodbook_filter_query_result", $product_query_result);
        echo $product_query_result;
        exit;

    }

    public function getProductById()
    {

        $product_id = !empty($_POST['product_id']) ? $_POST['product_id'] : '';

        if (empty($product_id)) {
            return $product_id;
        }

        $options = get_option('foodbook_options');

        $product = wc_get_product($product_id);
        //
        $addOnsType = $options['product-extra-add-ons-from'] ?? '';
        $decodedFeaturedData = '';
        //get product extra features from terms
        if ($addOnsType == 'global_term') {
            $addonsTerms = get_the_terms($product_id, 'addons');
            $getAddons = [];
            if (!empty($addonsTerms)) {
                foreach ($addonsTerms as $term) {
                    $getAddons[] = json_decode(get_term_meta(absint($term->term_id), '_extra_featured', true), true);
                }
            }
            $decodedFeaturedData = $getAddons;
        }

        //get product extra features form product tabs
        if ($addOnsType != 'global_term') {
            $featured = get_post_meta($product_id, '_extra_featured', true);
            $decodedFeaturedData = json_decode($featured, true);
        }

        // Get nutrition information
        $nutritionData = get_post_meta($product_id, '_nutrition_information', true);
        $nutritionData = json_decode($nutritionData, true);

        // Product Attributes
        $defaultAttributes = $product->get_default_attributes();

        $defaultAttributes = array_values($defaultAttributes);
        $defaultAttributes = implode('', $defaultAttributes);

        $attributes = [];

        if ($product->is_type('variable')) {

            if (!empty($product->get_attributes())) {

                foreach ($product->get_attributes() as $attribute) {

                    $name = str_replace(['pa_', '-'], ['', ' '], $attribute->get_name());
                    // Assume $terms is the array returned by get_terms function
                    $terms = $attribute->get_terms();

                    // Check if terms are not null and sort them by term_id
                    if ($terms !== null && is_array($terms)) {

                        usort($terms, function ($a, $b) {
                            return $b->term_id - $a->term_id;
                        });

                    }

                    $attributes[$name] = [
                        'name' => sanitize_title($attribute->get_name()),
                        'attribute' => 'attribute_' . sanitize_title($attribute->get_name()),
                        'options' => $terms

                    ];

                }

            }

        }

        // Product Thumbnail
        $thumbnail = wp_get_attachment_image_url($product->get_image_id(), 'full');

        // Product gallery
        $imageIds = $product->get_gallery_image_ids();

        $galleryImg = [];
        if (!empty($imageIds)) {
            foreach ($imageIds as $imageId) {
                $galleryImg[] = wp_get_attachment_image_url($imageId, 'full');
            }
        }

        // Product type
        if ($product->is_type('simple')) {
            $sale_price = $product->get_sale_price();
            $regular_price = $product->get_regular_price();
        } elseif ($product->is_type('variable')) {
            $sale_price = $product->get_variation_sale_price('min', true);
            $regular_price = $product->get_variation_regular_price('max', true);
        }

        // Rating
        $avRating = $product->get_average_rating();
        $reviewCount = $product->get_review_count();

        $starRating = foodbook_rating_reviews(esc_html($avRating), false);

        //
        $isTaxes = get_option('woocommerce_calc_taxes');
        $taxStatus = $product->get_tax_status();

        if ($isTaxes && $taxStatus) {
            $productPrice = wc_get_price_including_tax($product);
        } else {
            $productPrice = $product->price;
        }

        // check verified owner
        $verified_owner = wc_customer_bought_product('', get_current_user_id(), absint($product->get_id()));

        $productData = array(

            'id' => $product->get_id(),
            'title' => $product->get_name(),
            'slug' => $product->get_slug(),
            'sku' => $product->get_sku(),
            'description' => wpautop($product->get_description()),
            'short_description' => $product->get_short_description(),
            'type' => $product->get_type(),
            'price' => $productPrice,
            'price_html' => $product->get_price_html(),
            'manage_stock' => $product->get_manage_stock(),
            'stock_status' => $product->get_stock_status(),
            'stock_quantity' => $product->get_stock_quantity(),
            'display_price' => foodbook_woo_custom_number_format($productPrice),
            'regular_price' => $regular_price,
            'display_regular_price' => foodbook_price_number_formating($regular_price, false),
            'sale_price' => $sale_price,
            'display_sale_price' => foodbook_price_number_formating($sale_price, false),
            'thumbnail' => $thumbnail ? $thumbnail : FOODBOOK_DIR_URL . '/assets/img/400.svg',
            'galleryimgs' => $galleryImg,
            'attributes' => $attributes,
            'attributes_count' => count($attributes),
            'defaultAttributes' => $defaultAttributes,
            'star_rating' => wp_kses_post($starRating),
            'reviewcount' => esc_html($reviewCount),
            'verified_owner' => esc_html($verified_owner),
            'extraFeatured' => apply_filters('foodbook_product_extra_addons', $decodedFeaturedData, $product),
            'nutrition' => $nutritionData

        );
        $productData = apply_filters("foodbook_filter_product_data", $productData, $product);
        echo wp_json_encode($productData);

        exit;
    }

    public function getProductReviewsByid()
    {

        if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {

            $args = array('post_type' => 'product', 'post_id' => absint($_POST['product_id']));
            $comments = get_comments($args);
            wp_list_comments(array('callback' => 'woocommerce_comments'), $comments);

        }

        exit;

    }

    public function get_variation_data()
    {
        $product_id = isset($_POST['pid']) ? absint($_POST['pid']) : 0;
        if (!$product_id) {
            wp_send_json_error(['message' => 'Product ID is required']);
            wp_die();
        }

        $product = wc_get_product($product_id);
        if (!$product || !$product->is_type('variable')) {
            wp_send_json_error(['message' => 'Product is not variable']);
            wp_die();
        }

        /* Get variation attribute based on product ID */
        $product_variations = $product->get_available_variations();

        $variations = [];

        foreach ($product_variations as $val) {
            $variations[] = [
                'attributes' => $val['attributes'],
                'variation_id' => $val['variation_id'],
                'price_html' => $val['price_html'],
                'display_price' => $val['display_price'],
                'display_regular_price' => $val['display_regular_price']
            ];
        }

        // Si no hay variaciones disponibles
        if (empty($variations)) {
            wp_send_json_error(['message' => 'No variations available']);
            wp_die();
        }

        // Si no se enviaron atributos, devolver la primera variación
        if (!isset($_POST['attribute']) || empty($_POST['attribute'])) {
            $first = $variations[0];
            wp_send_json_success([
                'variation_id' => $first['variation_id'],
                'price_html' => $first['price_html'],
                'display_price' => $first['display_price'],
                'display_regular_price' => $first['display_regular_price']
            ]);
            wp_die();
        }

        // Get selected attribute
        $h = [];
        if (is_array($_POST['attribute'])) {
            foreach ($_POST['attribute'] as $o) {
                if (is_array($o) && isset($o[0]) && isset($o[1])) {
                    $h[$o[0]] = sanitize_title($o[1]);
                }
            }
        }

        // get attribute id
        $p = (new \WC_Product_Data_Store_CPT())->find_matching_product_variation(
            $product,
            $h
        );

        // Buscar la variación que coincida
        foreach ($variations as $v) {
            if ($v['variation_id'] == $p) {
                $attr = [
                    'variation_id' => $v['variation_id'],
                    'price_html' => $v['price_html'],
                    'display_price' => $v['display_price'],
                    'display_regular_price' => $v['display_regular_price']
                ];

                wp_send_json_success($attr);
                wp_die();
            }
        }

        // Si no encontramos coincidencia, devolver la primera variación
        $first = $variations[0];
        wp_send_json_success([
            'variation_id' => $first['variation_id'],
            'price_html' => $first['price_html'],
            'display_price' => $first['display_price'],
            'display_regular_price' => $first['display_regular_price']
        ]);
        wp_die();
    }

    public function wooAjaxAddToCart()
    {

        $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id']));
        $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
        $variation_id = !empty($_POST['variation_id']) ? absint($_POST['variation_id']) : '';
        $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
        $product_status = get_post_status($product_id);
        $variation = !empty($_POST['attributes']) ? $_POST['attributes'] : '';

        $extra_optionsTotalPrice = !empty($_POST['extra_options']) ? $_POST['extra_options'] : '';
        $extra_formatted_options = !empty($_POST['extra_formatted_options']) ? implode(' | ', $_POST['extra_formatted_options']) : '';

        // Process Extra options price
        $totalExtraOPtionsPrice = !empty($extra_optionsTotalPrice) ? array_sum($extra_optionsTotalPrice) : '';

        $instructions = !empty($_POST['instructions']) ? $_POST['instructions'] : '';
        // Extra features
        $cart_item_data = [
            'item_instructions' => sanitize_text_field($instructions),
            'extra_options' => $extra_formatted_options,
            'extra_options_price' => $totalExtraOPtionsPrice
        ];

        if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation, $cart_item_data) && 'publish' === $product_status) {

            do_action('woocommerce_ajax_added_to_cart', $product_id);

            if ('yes' === get_option('woocommerce_cart_redirect_after_add')) {
                wc_add_to_cart_message(array($product_id => $quantity), true);
            }

            \WC_AJAX::get_refreshed_fragments();

        } else {

            $notices = end(wc_get_notices('error'));
            $data = array(
                'status' => false,
                'status_msg' => $notices['notice'],
                'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id)
            );

            echo wp_send_json($data);
        }

        wp_die();
    }

    public function getCartItems()
    {

        //global $woocommerce;
        $items = WC()->cart->get_cart();
        $cartTotal = WC()->cart->get_cart_subtotal();
        $cartCount = WC()->cart->get_cart_contents_count();
        $cartBefore = foodbook_wc_before_cart_hook();
        $currency_symbol = get_woocommerce_currency_symbol();

        $getItems = [];

        foreach ($items as $item => $values) {

            $_product = $values['data'];

            $extraOptionsPrice = !empty($values['extra_options_price']) ? $values['extra_options_price'] : 0;

            $getItems[] = [
                'cart_remove_url' => wc_get_cart_remove_url($item),
                'cart_item_key' => $item,
                'id' => $_product->get_id(),
                'sku' => $_product->get_sku(),
                'title' => $_product->get_title(),
                'image' => $_product->get_image(),
                'quantity' => $values['quantity'],
                'price' => WC()->cart->get_product_price($_product),
                'instructions' => $values['item_instructions'],
                'extra_options' => $values['extra_options'],
                'extra_options_total_price' => foodbook_price_number_formating($extraOptionsPrice),
                'item_sub_total' => WC()->cart->get_product_subtotal($_product, $values['quantity']),
                'variation_data' => $values['variation']

            ];

        }

        echo wp_send_json_success(['cart_total' => $cartTotal, 'cart_count' => $cartCount, 'items' => $getItems, 'hook_cart_before' => $cartBefore]);

        exit;

    }

    public function cart_item_remove()
    {

        $cart_item_key = $_POST['cart_item_key'];
        $t = WC()->cart->remove_cart_item($cart_item_key);

    }
    public function set_shipping_methods()
    {

        if (isset($_POST['method'])) {

            WC()->session->set('chosen_shipping_methods', array($_POST['method']));

            // Update shipping and cart total
            WC()->cart->calculate_shipping();
            WC()->cart->calculate_totals();

        }

        exit;

    }
    public function add_discount()
    {

        $code = '';

        if (isset($_POST['coupon_code'])) {
            $code = $_POST['coupon_code'];
        }

        $ret = WC()->cart->add_discount($code);

        exit;

    }
    public function miniCartQtyUpdate()
    {

        $itemQty = isset($_POST['item_qty']) ? $_POST['item_qty'] : '';
        $cart_item_key = isset($_POST['item_id']) ? $_POST['item_id'] : '';

        WC()->cart->set_quantity($cart_item_key, $itemQty);
        //
        $this->getCartItems();

        die();

    }

}

// Products Class init
new Products();