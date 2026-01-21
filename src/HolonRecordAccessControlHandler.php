<?php

namespace Drupal\eupn_holon;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;

class HolonRecordAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    $bundle = $entity->bundle();

    // Is the current user the subject of this holon?
    $subject = $entity->get('field_subject')->entity;
    $is_subject = $subject && $subject->id() === $account->id();

    switch ($operation) {

      case 'view':
        if ($is_subject) {
          return AccessResult::allowedIfHasPermission(
            $account,
            "view own {$bundle} holon"
          );
        }
        return AccessResult::allowedIfHasPermission(
          $account,
          "view any {$bundle} holon"
        );

      case 'update':
        if ($is_subject) {
          return AccessResult::allowedIfHasPermission(
            $account,
            "edit own {$bundle} holon"
          );
        }
        return AccessResult::allowedIfHasPermission(
          $account,
          "edit any {$bundle} holon"
        );

      case 'delete':
        if ($is_subject) {
          return AccessResult::allowedIfHasPermission(
            $account,
            "delete own {$bundle} holon"
          );
        }
        return AccessResult::allowedIfHasPermission(
          $account,
          "delete any {$bundle} holon"
        );
    }

    return AccessResult::neutral();
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL) {
    if ($entity_bundle) {
      return AccessResult::allowedIfHasPermission(
        $account,
        "create {$entity_bundle} holon"
      );
    }

    return AccessResult::neutral();
  }

}
