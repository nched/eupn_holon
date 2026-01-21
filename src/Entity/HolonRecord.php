<?php

namespace Drupal\eupn_holon\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\Core\Entity\EntityStorageInterface;

use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\RevisionableContentEntityBase;
use Drupal\user\EntityOwnerTrait;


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
 *     "published" = "status",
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
 *       "revision" = "Drupal\Core\Entity\Routing\RevisionHtmlRouteProvider::class",
 *     },
 *   },
 *   bundle_entity_type = "eupn_holon_type",
 *   field_ui_base_route = "entity.eupn_holon_type.edit_form",
 *   links = {
 *     "canonical" = "/admin/eupn_holon/{eupn_holon_record}",
 *     "add-page" = "/eupn_holon/add",
 *     "add-form" = "/eupn_holon/add/{eupn_holon_type}",
 *     "edit-form" = "/admin/eupn_holon/{eupn_holon_record}/edit",
 *     "delete-form" = "/admin/eupn_holon/{eupn_holon_record}/delete",
 *     "collection" = "/admin/content/eupn_holon",
 *     "revision" = "/admin/eupn_holon/{eupn_holon_record}/revisions/{eupn_holon_record_revision}/view",
 *     "revision-delete-form" = "/admin/eupn_holon/{eupn_holon_record}/revision/{eupn_holon_record_revision}/delete",
 *     "revision-revert-form" = "/admin/eupn_holon/{eupn_holon_record}/revision/{eupn_holon_record_revision}/revert",
 *     "version-history" = "/admin/eupn_holon/{eupn_holon_record}/revisions",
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
   * Gets the user owner.
   */
  public static function getCurrentUserId() {
    return [\Drupal::currentUser()->id()];
  }

  /**
   * {@inheritdoc}
   */
  public function getOwner() {
    return $this->get('uid')->entity;
  }

  /**
   * {@inheritdoc}
   */
  public function getOwnerId() {
    return $this->get('uid')->target_id;
  }

  /**
   * {@inheritdoc}
   */
  public function setOwner(UserInterface $account) {
    $this->set('uid', $account->id());
    return $this;
  }
  /**
   * {@inheritdoc}
   */
  public function setOwnerId($uid) {
    $this->set('uid', $uid);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);

  $fields['uid'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Created by'))
    ->setDescription(t('The user who created the holon record.'))
    ->setSetting('target_type', 'user')
    ->setDefaultValueCallback('Drupal\eupn_holon\Entity\HolonRecord::getCurrentUserId')
    ->setRevisionable(TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setDisplayConfigurable('form', FALSE);

  $fields['label'] = BaseFieldDefinition::create('string')
    ->setLabel(t('Label'))
    ->setRequired(TRUE)
    ->setRevisionable(TRUE)
    ->setSettings([
      'max_length' => 255,
      'text_processing' => 0,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE);

  $fields['field_subject'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Subject'))
    ->setDescription(t('Entity this holon record is about.'))
    ->setSetting('target_type', 'user')
    ->setRequired(TRUE)
    ->setRevisionable(TRUE)
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE);


    // Bundle field (critical for Field UI).
    $fields['type'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Holon type'))
      ->setDescription(t('The holon type.'))
      ->setSetting('target_type', 'eupn_holon_type')
      ->setRequired(TRUE)
      ->setReadOnly(TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
    ->setLabel(t('Created'))
    ->setDescription(t('The time that the holon record was created.'))
    ->setRevisionable(TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setDisplayConfigurable('form', FALSE);

    $fields['changed'] = BaseFieldDefinition::create('changed')
    ->setLabel(t('Changed'))
    ->setDescription(t('The time that the holon record was last edited.'))
    ->setRevisionable(TRUE);

    $fields['revision_id'] = BaseFieldDefinition::create('integer')
      ->setLabel(t('Revision ID'))
      ->setReadOnly(TRUE);

    $fields['revision_created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Revision created'))
      ->setRevisionable(TRUE);

    $fields['revision_uid'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Revision user'))
      ->setSetting('target_type', 'user')
      ->setRevisionable(TRUE);

    $fields['revision_log'] = BaseFieldDefinition::create('string_long')
      ->setLabel(t('Revision log message'))
      ->setRevisionable(TRUE);

    return $fields;
  }

}
