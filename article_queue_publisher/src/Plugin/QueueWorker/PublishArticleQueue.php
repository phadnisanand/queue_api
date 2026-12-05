<?php

namespace Drupal\article_queue_publisher\Plugin\QueueWorker;

use Drupal\Core\Queue\QueueWorkerBase;
use Drupal\node\Entity\Node;

/**
 * Publishes queued article nodes.
 *
 * @QueueWorker(
 *   id = "publish_article_queue",
 *   title = @Translation("Publish Article Queue"),
 *   cron = {"time" = 30}
 * )
 */
class PublishArticleQueue extends QueueWorkerBase {

  /**
   * {@inheritdoc}
   */
  public function processItem($data) {

    if (empty($data['nid'])) {
      return;
    }

    $node = Node::load($data['nid']);

    if (!$node) {
      return;
    }

    if ($node->bundle() !== 'article') {
      return;
    }

    if (!$node->isPublished()) {
      $node->setPublished(TRUE);
      $node->save();

      \Drupal::logger('article_queue_publisher')
        ->notice('Published article @nid', [
          '@nid' => $node->id(),
        ]);
    }
  }

}