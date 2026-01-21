<?php

namespace Drupal\eupn_holon;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

/**
 * List builder for Holon records.
 */
class HolonRecordListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['label'] = $this->t('Title');
    $header['type'] = $this->t('Type');
    $header['subject'] = $this->t('Subject');
    $header['created'] = $this->t('Created');
    $header += parent::buildHeader();
    return $header;
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\eupn_holon\Entity\HolonRecord $entity */

    $row['label'] = $entity->label();
    $row['type'] = $entity->bundle();

    $subject = $entity->get('field_subject')->entity;
    $row['subject'] = $subject ? $subject->label() : $this->t('—');

    $row['created'] = \Drupal::service('date.formatter')
      ->format($entity->getCreatedTime(), 'short');

    $row += parent::buildRow($entity);
    return $row;
  }

}
