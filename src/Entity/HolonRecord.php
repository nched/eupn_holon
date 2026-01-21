<?php

namespace Drupal\eupn_holon\Entity;

use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\RevisionableContentEntityBase;
use Drupal\eupn_holon\HolonInterface;
use Drupal\user\EntityOwnerTrait;
use Drupal\Core\Entity\ContentEntityBase;

/**
 * Defines a Holon Record entity.
 *
 * @ContentEntityType(
 *   id = "eupn_holon_record",
 *   label = @Translation("Holon record"),
 *   base_table = "eupn_holon_record",
 *   revision_table = "eupn_holon_record_revision",
 *   revision_data_table = "eupn_holon_record_field_revision",
 *   translatable = FALSE,
 *   show_revision_ui = TRUE,  
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "revision" = "revision_id",
 *     "bundle" = "type",
 *     "uid" = "uid",
 *     "label" = "label",
 *     "owner" = "uid",
 *   },
 *   revision_metadata_keys = {
 *     "revision_user" = "revision_uid",
 *     "revision_created" = "revision_created",
 *     "revision_log_message" = "revision_log",
 *   },
 *   fieldable = TRUE,
 *   admin_permission = "administer eupn holon",
 *   handlers = {
 *     "list_builder" = "Drupal\eupn_holon\HolonRecordListBuilder",
 *     "views_data" = "Drupal\views\EntityViewsData",
 *     "access" = "Drupal\eupn_holon\HolonRecordAccessControlHandler",
*     "form" = {
 *       "default" = "Drupal\Core\Entity\ContentEntityForm",
 *       "add" = "Drupal\eupn_holon\Form\HolonRecordForm",
 *       "edit" = "Drupal\eupn_holon\Form\HolonRecordForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm",
 *       "delete-multiple-confirm" = "Drupal\Core\Entity\Form\DeleteMultipleForm",
 *       "revision-delete" = "Drupal\Core\Entity\Form\RevisionDeleteForm::class",
 *       "revision-revert" = "Drupal\Core\Entity\Form\RevisionRevertForm::class",
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider",
 *       "revision" = "Drupal\Core\Entity\Routing\RevisionHtmlRouteProvider",
 *     },
 *   },
 *   bundle_entity_type = "eupn_holon_type",
 *   field_ui_base_route = "entity.eupn_holon_type.edit_form",
 *   links = {
 *     "collection" = "/admin/content/eupn_holon",
 *     "add-form" = "/eupn_holon/add/{eupn_holon_type}",
 *     "add-page" = "/eupn_holon/add",
 *     "canonical" = "/eupn_holon/{eupn_holon_record}",
 *     "edit-form" = "/eupn_holon/{eupn_holon_record}/edit",
 *     "delete-form" = "/eupn_holon/{eupn_holon_record}/delete",
 *     "delete-multiple-form" = "/admin/content/test/delete-multiple",
 *     "revision" = "/eupn_holon/{eupn_holon_record}/revision/{eupn_holon_record_revision}/view",
 *     "revision-delete-form" = "/eupn_holon/{eupn_holon_record}/revision/{eupn_holon_record_revision}/delete",
 *     "revision-revert-form" = "/eupn_holon/{eupn_holon_record}/revision/{eupn_holon_record_revision}/revert",
 *     "version-history" = "/eupn_holon/{eupn_holon_record}/revisions",
 *   }
 * )
 */
class HolonRecord extends RevisionableContentEntityBase implements HolonInterface {

  use EntityChangedTrait;
  use EntityOwnerTrait;

  /**
   * {@inheritdoc}
   */
public function preSave(EntityStorageInterface $storage): void {
  parent::preSave($storage);

  // Only set owner if truly unset.
  if ($this->getOwnerId() === NULL) {
    $this->setOwnerId(\Drupal::currentUser()->id());
  }
}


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
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['label'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Label'))
      ->setRequired(TRUE)
      ->setRevisionable(TRUE)
      ->setSetting('max_length', 255)
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => -5,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('view', [
        'label' => 'hidden',
        'type' => 'string',
        'weight' => -5,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['uid'] = BaseFieldDefinition::create('entity_reference')
      ->setRevisionable(TRUE)
      ->setLabel(t('Creator'))
      ->setSetting('target_type', 'user')
      ->setDefaultValueCallback(self::class . '::getDefaultEntityOwner')
      ->setDisplayOptions('form', [
        'type' => 'entity_reference_autocomplete',
        'settings' => [
          'match_operator' => 'CONTAINS',
          'size' => 60,
          'placeholder' => '',
        ],
        'weight' => 15,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'author',
        'weight' => 15,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Authored on'))
      ->setDescription(t('The time that the holon record was created.'))
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'timestamp',
        'weight' => 20,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayOptions('form', [
        'type' => 'datetime_timestamp',
        'weight' => 20,
      ])
      ->setDisplayConfigurable('view', TRUE);

    $fields['field_subject'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Subject'))
      ->setDescription(t('Entity this holon record is about.'))
      ->setSetting('target_type', 'user')
      ->setRequired(TRUE)
      ->setRevisionable(TRUE)
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

      $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'))
      ->setDescription(t('The time that the holon record was last edited.'));

     return $fields;
  }

}
