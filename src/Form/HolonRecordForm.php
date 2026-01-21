<?php

namespace Drupal\eupn_holon\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Form controller for the test entity edit forms.
 */
class HolonRecordForm extends ContentEntityForm {

  /**
   * {@inheritdoc}
   */
  public function save(array $form, FormStateInterface $form_state): int {
    $result = parent::save($form, $form_state);

    $message_args = ['%label' => $this->entity->toLink()->toString()];
    $logger_args = [
      '%label' => $this->entity->label(),
      'link' => $this->entity->toLink($this->t('View'))->toString(),
    ];

    switch ($result) {
      case SAVED_NEW:
        $this->messenger()->addStatus($this->t('New test %label has been created.', $message_args));
        $this->logger('test')->notice('New test %label has been created.', $logger_args);
        break;

      case SAVED_UPDATED:
        $this->messenger()->addStatus($this->t('The test %label has been updated.', $message_args));
        $this->logger('test')->notice('The test %label has been updated.', $logger_args);
        break;

      default:
        throw new \LogicException('Could not save the entity.');
    }

    $form_state->setRedirectUrl($this->entity->toUrl());

    return $result;
  }


  public function buildForm(array $form, FormStateInterface $form_state) {
    $form = parent::buildForm($form, $form_state);

    // Always create a new revision.
    $this->entity->setNewRevision(TRUE);
    $this->entity->setRevisionCreationTime(\Drupal::time()->getRequestTime());
    $this->entity->setRevisionUserId($this->currentUser()->id());

    // Remove the "Create new revision" checkbox if present.
    if (isset($form['revision'])) {
      unset($form['revision']);
    }

    // Ensure revision log message is visible and required.
    if (isset($form['revision_log'])) {
      $form['revision_log']['#required'] = TRUE;
    }

    return $form;
  }


}