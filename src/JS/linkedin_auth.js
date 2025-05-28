jQuery(document).ready(function($) {
    // Check if the LinkedIn tab exists (replace with your actual tab label)
    var tabLabel = 'LinkedIn'; // Tab label you set in ACF
    var tab = $('li.active a:contains("'+tabLabel+'")');

    // If the LinkedIn tab is found, append the button inside it
    if (tab.length > 0) {
        var callback_site = LINKED_IN_CALLBACK;
        var URL = 'https://www.linkedin.com/oauth/v2/authorization'
        +'?response_type=code'
        +`&redirect_uri=${callback_site}`
        +'&scope=openid+profile+email+w_member_social+w_organization_social+r_organization_admin';

        var bearer_token_field = $('#acf-field_rds_custom_form_fields_rds_linked_in_bearer_auth_token');
        bearer_token_field.prop('disabled', true);

        
        $('#linked-in-app-auth').click(function() {
            console.log('linked-in-app-auth');
            var client_id_value = $('#acf-field_rds_custom_form_fields_rds_linked_in_client_id').val();
            var targetWindow = window.open(URL+`&client_id=${client_id_value}`, 'linkedinAuth', 'width=600,height=600');
        });
    }

    window.addEventListener("message", (event) => {
        if (event?.data?.source == 'linkedinAuth') {
            console.log(event?.data)
            bearer_token_field?.val(event?.data?.code);
        }
    });
});