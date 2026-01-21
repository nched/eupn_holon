<?php

namespace Drupal\eupn_holon;

use Drupal\eupn_holon\Entity\HolonType;

/**
 * Provides per-holon-type permissions.
 */
class HolonPermissions {

  /**
   * Returns an array of holon type permissions.
   */
  public static function holonTypePermissions() {
    $permissions = [];

    /** @var \Drupal\eupn_holon\Entity\HolonType[] $types */
    $types = HolonType::loadMultiple();

    foreach ($types as $type_id => $type) {
      $label = $type->label();

      $permissions += [
        "create {$type_id} holon" => [
          'title' => t('Create %label holon records', ['%label' => $label]),
        ],
        "view own {$type_id} holon" => [
          'title' => t('View own %label holon records', ['%label' => $label]),
        ],
        "view any {$type_id} holon" => [
          'title' => t('View any %label holon records', ['%label' => $label]),
        ],
        "edit own {$type_id} holon" => [
          'title' => t('Edit own %label holon records', ['%label' => $label]),
        ],
        "edit any {$type_id} holon" => [
          'title' => t('Edit any %label holon records', ['%label' => $label]),
        ],
        "delete own {$type_id} holon" => [
          'title' => t('Delete own %label holon records', ['%label' => $label]),
        ],
        "delete any {$type_id} holon" => [
          'title' => t('Delete any %label holon records', ['%label' => $label]),
        ],
        "view {$type_id} holon revisions" => [
          'title' => t('View %label holon record revisions', ['%label' => $label]),
        ],
        "revert {$type_id} holon revisions" => [
          'title' => t('Revert %label holon record revisions', ['%label' => $label]),
        ],
        "delete {$type_id} holon revisions" => [
          'title' => t('Delete %label holon record revisions', ['%label' => $label]),
        ],
      ];
    }

    return $permissions;
  }

}
