<?php /** @noinspection PhpUnused */

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultAllowed;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Access\AccessResultNeutral;
use Drupal\Core\Access\AccessResultReasonInterface;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Session\AccountInterface;

class ActivityAccess extends EntityAccessControlHandler
{
    protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account): AccessResultReasonInterface|AccessResultNeutral|AccessResult|AccessResultInterface
    {
        return match ($operation) {
            'view', 'update', 'delete' => AccessResult::allowedIfHasPermission($account, 'manage esn activities api settings'),
            default => AccessResult::neutral(),
        };
    }

    protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL): AccessResultReasonInterface|AccessResult|AccessResultInterface
    {
        return AccessResult::allowed();
    }

    protected function checkFieldAccess($operation, FieldDefinitionInterface $field_definition, AccountInterface $account, FieldItemListInterface|null $items = NULL): AccessResultReasonInterface|AccessResult|AccessResultAllowed|AccessResultInterface
    {
        if ($operation == 'edit') {
            if ($account->hasPermission('manage esn activities api settings')) {
                return AccessResult::allowed();
            }
        }
        return parent::checkFieldAccess($operation, $field_definition, $account, $items);
    }
}