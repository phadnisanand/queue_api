<?php

namespace Drupal\article_queue_publisher\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class PublishArticleForm extends FormBase {

  public function getFormId() {
    return 'publish_article_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {

    $form['nid'] = [
      '#type' => 'number',
      '#title' => $this->t('Article Node ID'),
      '#required' => TRUE,
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Add to Queue'),
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {

    $queue = \Drupal::queue('publish_article_queue');

    $queue->createItem([
      'nid' => $form_state->getValue('nid'),
    ]);

    $this->messenger()->addStatus(
      $this->t('Article added to queue.')
    );
  }

}