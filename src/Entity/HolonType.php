<?php

namespace Drupal\eupn_holon\Entity;

use Drupal\Core\Config\Entity\ConfigEntityBundleBase;


/**
 * @ConfigEntityType(
 *   id = "eupn_holon_type",
 *   label = @Translation("Eupn Holon Type"),
 *   bundle_of = "eupn_holon_record",
 *   config_prefix = "eupn_holon_type",
 *   entity_keys = {
 *     "id" = "id",
 *     "label" = "label",
 *     "uuid" = "uuid"
 *   },
 *   config_export = {
 *     "id",
 *     "label",
 *     "uuid",
 *    "description"
 *   },
 *   handlers = {
 *     "view_builder" = "Drupal\Core\Entity\EntityViewBuilder",
 *     "list_builder" = "Drupal\eupn_holon\HolonTypeListBuilder",
 *     "form" = {
 *       "add" = "Drupal\eupn_holon\Form\HolonTypeForm",
 *       "edit" = "Drupal\eupn_holon\Form\HolonTypeForm",
 *       "delete" = "Drupal\Core\Entity\EntityDeleteForm",
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider",
 *     },
 *   },
 *   admin_permission = "administer eupn holon",
 *   links = {
 *     "canonical" = "/admin/structure/eupn_holon_type/{eupn_holon_type}",
 *     "add-form" = "/admin/structure/eupn_holon_type/add",
 *     "edit-form" = "/admin/structure/eupn_holon_type/{eupn_holon_type}/edit",
 *     "delete-form" = "/admin/structure/eupn_holon_type/{eupn_holon_type}/delete",
 *     "collection" = "/admin/structure/eupn_holon_type",
 *   }
 * )
 */

class HolonType extends ConfigEntityBundleBase {

  /**
   * The description of the holon type.
   *
   * @var string
   */
  protected $id;

  protected $label;

  protected $description = '';

  /**
   * Gets the description.
   */
  public function getDescription(): string {
    return $this->description ?? '';
  }

  /**
   * Sets the description.
   */
  public function setDescription(string $description): self {
    $this->description = $description;
    return $this;
  }

}
