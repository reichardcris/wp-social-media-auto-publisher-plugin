<?php

namespace RedskySocialPublisher\Fields;

use RedskySocialPublisher\Fields\RdsCustomFields;
use RedskySocialPublisher\Fields\LinkedInFields;
use RedskySocialPublisher\Fields\TwitterFields;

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
