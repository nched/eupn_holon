<?php

namespace Drupal\eupn_holon\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

class HolonRecordForm extends ContentEntityForm {

    public function buildForm(array $form, FormStateInterface $form_state) {
    $form = parent::buildForm($form, $form_state);

    // Remove "Create new revision" checkbox.
    unset($form['revision']);

    $form['revision_information'] = [
        '#type' => 'details',
        '#title' => $this->t('Revision information'),
        '#open' => TRUE,
        '#weight' => 90,
    ];

    $form['revision_information']['revision_log'] = [
        '#type' => 'textarea',
        '#title' => $this->t('Revision log message'),
        '#default_value' => '',
        '#parents' => ['revision_log'],
    ];

    return $form;
    }

    public function save(array $form, FormStateInterface $form_state) {

    // Set creator on first save only.
    if ($this->entity->isNew() && $this->entity->get('uid')->isEmpty()) {
        $this->entity->set('uid', $this->currentUser()->id());
    }

    $this->entity->setNewRevision(TRUE);
    $this->entity->set('revision_uid', $this->currentUser()->id());
    $this->entity->set('revision_log', $form_state->getValue('revision_log'));

    return parent::save($form, $form_state);
    }

}