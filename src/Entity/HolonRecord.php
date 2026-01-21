<?php

namespace Drupal\eupn_holon\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\user\Entity\User;
use Drupal\Core\Entity\EntityChangedInterface;


/**
 * Defines a Holon Record entity.
 *
 * @ContentEntityType(
 *   id = "eupn_holon_record",
 *   label = @Translation("Holon record"),
 *   base_table = "eupn_holon_record",
  *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "bundle" = "type",
 *   },
 *   fieldable = TRUE,
 *   admin_permission = "administer eupn holon",
 *   handlers = {
 *     "view_builder" = "Drupal\Core\Entity\EntityViewBuilder",
 *     "list_builder" = "Drupal\eupn_holon\HolonRecordListBuilder",
 *     "access" = "Drupal\eupn_holon\HolonRecordAccessControlHandler",
 *     "views_data" = "Drupal\views\EntityViewsData",
 *     "form" = {
 *       "default" = "Drupal\Core\Entity\ContentEntityForm",
 *       "add" = "Drupal\Core\Entity\ContentEntityForm",
 *       "edit" = "Drupal\Core\Entity\ContentEntityForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm",
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider",
 *     },
 *   },
 *   bundle_entity_type = "eupn_holon_type",
 *   field_ui_base_route = "entity.eupn_holon_type.edit_form",
 *   links = {
 *     "canonical" = "/eupn_holon/{eupn_holon_record}",
 *     "add-page" = "/eupn_holon/add",
 *     "add-form" = "/eupn_holon/add/{eupn_holon_type}",
 *     "edit-form" = "/eupn_holon_record/{eupn_holon_record}/edit",
 *     "delete-form" = "/eupn_holon_record/{eupn_holon_record}/delete",
 *     "collection" = "/admin/content/eupn_holon",
 *   }
 * )
 */
class HolonRecord extends ContentEntityBase implements EntityChangedInterface {

  /**
   * {@inheritdoc}
   */
  public function getChangedTime() {
    return $this->get('changed')->value;
  }

    /**
   * {@inheritdoc}
   */
  public function setChangedTime($timestamp) {
    $this->set('changed', $timestamp);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getChangedTimeAcrossTranslations() {
    return $this->getChangedTime();
  }
  

  /**
   * Gets the created time.
   */
  public function getCreatedTime() {
    return $this->get('created')->value;
  }

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);

    // Label (required for entity_keys[label]).
    $fields['label'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Label'))
      ->setRequired(TRUE)
      ->setSettings([
        'max_length' => 255,
        'text_processing' => 0,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    // Bundle field (critical for Field UI).
    $fields['type'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Holon type'))
      ->setDescription(t('The holon type.'))
      ->setSetting('target_type', 'eupn_holon_type')
      ->setRequired(TRUE)
      ->setReadOnly(TRUE);

    // Subject (usually a user).
    $fields['field_subject'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Subject'))
      ->setDescription(t('Entity this holon record is about.'))
      ->setSetting('target_type', 'user')
      ->setRequired(TRUE)
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
    ->setLabel(t('Created'))
    ->setDescription(t('The time that the holon record was created.'))
    ->setDisplayConfigurable('view', TRUE)
    ->setDisplayConfigurable('form', FALSE);

    $fields['changed'] = BaseFieldDefinition::create('changed')
    ->setLabel(t('Changed'))
    ->setDescription(t('The time that the holon record was last edited.'));

    return $fields;
  }

}
