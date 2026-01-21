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

    // Holon subject (NOT entity owner).
    $subject = $entity->get('field_subject')->entity;
    $is_subject = $subject && $subject->id() === $account->id();

    switch ($operation) {

      case 'view':
        // IMPORTANT:
        // Revision pages require BOTH revision access AND view access.
        // If revision access is allowed, view must be allowed too.
      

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
        
        /* ---------------- REVISION ACCESS ---------------- */

        case 'view revision':
        case 'view all revisions':
          return AccessResult::allowedIfHasPermissions(
            $account,
            [
              "view {$bundle} holon revision",
              "view any {$bundle} holon",
            ],
            'AND'
          );

        case 'revert':
          return AccessResult::allowedIfHasPermissions(
            $account,
            [
              "revert {$bundle} holon revision",
              "edit any {$bundle} holon",
            ],
            'AND'
          );

        case 'delete revision':
          return AccessResult::allowedIfHasPermission(
            $account,
            "delete {$bundle} holon revision"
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
