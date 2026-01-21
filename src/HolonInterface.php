<?php

namespace Drupal\eupn_holon;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a test entity type.
 */
interface HolonInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
