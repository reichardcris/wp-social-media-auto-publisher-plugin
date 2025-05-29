document.addEventListener('DOMContentLoaded', () => {
  // Check if the LinkedIn tab exists (replace with your actual tab label)
    function checkLoad() {
      var tabLabel = 'LinkedIn'; // Tab label you set in ACF
      var tab = Array.from(document.querySelectorAll('li.active a')).filter(el => el.textContent.includes(tabLabel));

      // console.log(tab);

      // If the LinkedIn tab is found, append the button inside it
      if (tab.length > 0) {
          var callback_site = LINKED_IN_CALLBACK;
          var URL = 'https://www.linkedin.com/oauth/v2/authorization'
          +'?response_type=code'
          +`&redirect_uri=${callback_site}`
          +'&scope=openid+profile+email+w_member_social+w_organization_social+r_organization_admin';

          var bearer_token_field = document.getElementById('acf-field_rds_custom_form_fields_rds_linked_in_bearer_auth_token');
          setInterval(() => {
            bearer_token_field.setAttribute('disabled', true);
          }, 2000);
          console.log('bearer_token_field ', bearer_token_field.disabled);

          
          document.getElementById('linked-in-app-auth').addEventListener('click', () => {
              console.log('linked-in-app-auth');
              var client_id_value = document.getElementById('acf-field_rds_custom_form_fields_rds_linked_in_client_id').value
              var targetWindow = window.open(URL+`&client_id=${client_id_value}`, 'linkedinAuth', 'width=600,height=600');
          });
      }
    }

    checkLoad();

    document.getElementById('acf-field_rds_custom_form_fields_rds_linked_in_enable_linkedin_autopublish')
      .addEventListener('change', () => {
        checkLoad();
      });

    window.addEventListener("message", (event) => {
        var bearer_token_field = document.getElementById('acf-field_rds_custom_form_fields_rds_linked_in_bearer_auth_token');
        if (event?.data?.source == 'linkedinAuth') {
            console.log(event?.data)
            bearer_token_field.value = event?.data?.code;
        }
    });
})