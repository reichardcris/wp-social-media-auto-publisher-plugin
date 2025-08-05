<?php

namespace WpSocialMediaAutoPublisher\Fields;

use WpSocialMediaAutoPublisher\Fields\RdsCustomFields;

class AcfBuilder {

  public static function register() {
    $field_groups = [
      new RdsCustomFields(),
    ];

    foreach ($field_groups as $field) {
      acf_add_local_field_group($field->getFieldGroup());
    }
  }
}
