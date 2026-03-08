jQuery(document).ready(function($) {
    $('.skip-installing-dependecy-button').on('click', function(e) {
        $('.ws-modal-wrap').hide();
    });
    $('.install-dependency-button, .activate-dependency-button').on('click', function(e) {
        
        e.preventDefault();
        var button = $(this);
        var actionType = button.hasClass('install-dependency-button') ? 'install' : 'activate';

        $.ajax({
            url: dependencyInstallObj.ajaxurl,
            type: 'POST',
            data: {
                action: 'foodbook_install_or_activate_dependency',
                nonce: dependencyInstallObj.dependency_install_nonce,
            },
            beforeSend: function() {
                var buttonText = actionType === 'install' ? dependencyInstallObj.get_text.installing + '...' : dependencyInstallObj.get_text.activating+'...';
                button.val(buttonText).attr('disabled', 'disabled');
            },
            success: function(response) {
                console.log(response);
                if (response.success) {
                    if (response.data.action === 'installed') {
                        $('.install-dependency-button').hide();        
                        $('.activate-dependency-button').show();                           
                    } else if (response.data.action === 'activated') {
                      //  location.reload(); // Refresh the page if activation was performed
                        // $(".next").trigger('click');
                        setTimeout( function() { 
                            location.reload();
                          }, 2000);
                     

                    }
                } else {
                   
                    $('.support-message').before('<p class="warning-message">' + response.data + '</p>');
                    button.val(dependencyInstallObj.get_text.installation_failed + '. '+dependencyInstallObj.get_text.try_again).removeAttr('disabled');
                }
            },
            error: function(er) {
          
                var errorMessage = 'An unexpected error occurred. ';
                
                // Get the status code and status text
                errorMessage += 'Status Code: ' + er.status + ' (' + er.statusText + '). '; // e.g., "404 (Not Found)" or "500 (Internal Server Error)"
                
                // Add more detailed error information from the response, if available
                if (er.responseText) {
                    errorMessage += 'Details: ' + er.responseText;
                }
                
                // Optionally, include any error message returned from the server
                var serverError = er.responseJSON && er.responseJSON.message ? er.responseJSON.message : '';
                if (serverError) {
                    errorMessage += ' Server Message: ' + serverError;
                }
                
                // Display the detailed error message within a <p> element with class "warning-message"
                $('.support-message').before('<p class="warning-message">' + errorMessage + '</p>');
                button.val(dependencyInstallObj.get_text.installation_failed + '. ' + dependencyInstallObj.get_text.try_again);
                button.removeAttr('disabled');
                ;
            }
        });
    });
});