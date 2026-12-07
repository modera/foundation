<?php

namespace Modera\SecurityBundle\DataInstallation;

use Doctrine\ORM\EntityManagerInterface;
use Modera\ExpanderBundle\Ext\ContributorInterface;
use Modera\SecurityBundle\Entity\Permission;
use Modera\SecurityBundle\Entity\PermissionCategory;
use Modera\SecurityBundle\Model\PermissionCategoryInterface;
use Modera\SecurityBundle\Model\PermissionInterface;
use Symfony\Contracts\Translation\LocaleAwareInterface;

/**
 * Service responsible for installing permissions and permission categories so later they can be used to manage
 * user permissions.
 *
 * It may run within a request (when a feature is switched on), so the existing records are read with one query and
 * the names are always stored in the default locale, not in the locale of the user who happens to trigger it.
 *
 * @copyright 2014 Modera Foundation
 */
class PermissionAndCategoriesInstaller
{
    /**
     * @var array{'categories': array<string, int>, 'permissions': array<string, int>}
     */
    private array $sortingPosition;

    /**
     * @internal
     *
     * @param array{'categories'?: array<string, int>, 'permissions'?: array<string, int>} $sortingPosition
     */
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ContributorInterface $permissionCategoriesProvider,
        private readonly ContributorInterface $permissionsProvider,
        private readonly LocaleAwareInterface $translator,
        private readonly string $defaultLocale,
        array $sortingPosition = [],
    ) {
        $this->sortingPosition = \array_merge([
            'categories' => [],
            'permissions' => [],
        ], $sortingPosition);
    }

    /**
     * @return array{'installed': int}
     */
    public function installCategories(): array
    {
        $permissionCategoriesInstalled = 0;
        $sortingPosition = $this->sortingPosition['categories'];

        /** @var PermissionCategoryInterface[] $permissionCategories */
        $permissionCategories = $this->getItemsInDefaultLocale($this->permissionCategoriesProvider);
        if (\count($permissionCategories) > 0) {
            $entityPermissionCategories = $this->findCategoriesByTechnicalName();
            foreach ($permissionCategories as $permissionCategory) {
                $entityPermissionCategory = $entityPermissionCategories[$permissionCategory->getTechnicalName()] ?? null;

                if (!$entityPermissionCategory) {
                    $entityPermissionCategory = new PermissionCategory();
                    $entityPermissionCategory->setTechnicalName($permissionCategory->getTechnicalName());

                    $this->em->persist($entityPermissionCategory);
                    $entityPermissionCategories[$permissionCategory->getTechnicalName()] = $entityPermissionCategory;

                    ++$permissionCategoriesInstalled;
                }

                $entityPermissionCategory->setName($permissionCategory->getName());

                $position = 0;
                if (isset($sortingPosition[$entityPermissionCategory->getTechnicalName()])) {
                    $position = $sortingPosition[$entityPermissionCategory->getTechnicalName()];
                }
                $entityPermissionCategory->setPosition($position);
            }
        }

        $this->em->flush();

        return [
            'installed' => $permissionCategoriesInstalled,
            // 'removed' => 0,
        ];
    }

    /**
     * @return array{'installed': int}
     */
    public function installPermissions(): array
    {
        $permissionInstalled = 0;
        $sortingPosition = $this->sortingPosition['permissions'];

        /** @var PermissionInterface[] $permissions */
        $permissions = $this->getItemsInDefaultLocale($this->permissionsProvider);
        $entityPermissions = [];
        foreach ($this->em->getRepository(Permission::class)->findAll() as $entityPermission) {
            $entityPermissions[$entityPermission->getRoleName()] = $entityPermission;
        }
        $categories = $this->findCategoriesByTechnicalName();
        foreach ($permissions as $permission) {
            $entityPermission = $entityPermissions[$permission->getRole()] ?? null;

            if (!$entityPermission && $permission->getLegacyRoleNames()) {
                foreach ($permission->getLegacyRoleNames() as $legacyRoleName) {
                    $entityPermission = $entityPermissions[$legacyRoleName] ?? null;
                    if ($entityPermission) {
                        unset($entityPermissions[$legacyRoleName]);
                        $entityPermission->setRoleName($permission->getRole());
                        $entityPermissions[$permission->getRole()] = $entityPermission;
                        break;
                    }
                }
            }

            if (!$entityPermission) {
                $entityPermission = new Permission();
                $entityPermission->setRoleName($permission->getRole());

                $this->em->persist($entityPermission);
                $entityPermissions[$permission->getRole()] = $entityPermission;

                ++$permissionInstalled;
            }

            $entityPermission->setDescription($permission->getDescription());
            $entityPermission->setName($permission->getName());

            $position = 0;
            if (isset($sortingPosition[$entityPermission->getRoleName()])) {
                $position = $sortingPosition[$entityPermission->getRoleName()];
            }
            $entityPermission->setPosition($position);

            $category = $categories[(string) $permission->getCategory()] ?? null;
            if ($category) {
                $entityPermission->setCategory($category);
            }
        }

        $this->em->flush();

        return [
            'installed' => $permissionInstalled,
            // 'removed' => 0,
        ];
    }

    /**
     * @return array<mixed>
     */
    private function getItemsInDefaultLocale(ContributorInterface $provider): array
    {
        $locale = $this->translator->getLocale();
        $this->translator->setLocale($this->defaultLocale);
        try {
            return $provider->getItems();
        } finally {
            $this->translator->setLocale($locale);
        }
    }

    /**
     * @return array<string, PermissionCategory>
     */
    private function findCategoriesByTechnicalName(): array
    {
        $categories = [];
        foreach ($this->em->getRepository(PermissionCategory::class)->findAll() as $category) {
            $categories[$category->getTechnicalName()] = $category;
        }

        return $categories;
    }
}
