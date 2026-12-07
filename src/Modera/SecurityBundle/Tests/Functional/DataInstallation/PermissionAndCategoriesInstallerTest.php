<?php

namespace Modera\SecurityBundle\Tests\Functional\DataInstallation;

use Modera\ExpanderBundle\Ext\ContributorInterface;
use Modera\SecurityBundle\DataInstallation\PermissionAndCategoriesInstaller;
use Modera\SecurityBundle\Entity\Permission as PermissionEntity;
use Modera\SecurityBundle\Entity\PermissionCategory as PermissionCategoryEntity;
use Modera\SecurityBundle\Model\Permission;
use Modera\SecurityBundle\Model\PermissionCategory;
use Symfony\Contracts\Translation\LocaleAwareInterface;

class PermissionAndCategoriesInstallerTest extends AbstractTestCase
{
    private PermissionAndCategoriesInstaller $installer;

    private ContributorInterface $permissionCategoriesProvider;

    private ContributorInterface $permissionsProvider;

    private string $locale = 'et';

    public function doSetUp(): void
    {
        $this->permissionCategoriesProvider = $this->createMock(ContributorInterface::class);
        $this->permissionsProvider = $this->createMock(ContributorInterface::class);

        $translator = $this->createMock(LocaleAwareInterface::class);
        $translator->method('getLocale')->willReturnCallback(fn (): string => $this->locale);
        $translator->method('setLocale')->willReturnCallback(function (string $locale): void {
            $this->locale = $locale;
        });

        $this->installer = new PermissionAndCategoriesInstaller(
            self::$em,
            $this->permissionCategoriesProvider,
            $this->permissionsProvider,
            $translator,
            'en',
        );
    }

    private function getLastRecordInDatabase($entityClass): ?object
    {
        $query = self::$em->createQuery(sprintf('SELECT e FROM %s e ORDER BY e.id DESC', $entityClass));
        $query->setMaxResults(1);

        return $query->getSingleResult();
    }

    private function assertValidResultStructure(array $result): void
    {
        $this->assertTrue(\is_array($result));
        $this->assertArrayHasKey('installed', $result);
        // $this->assertArrayHasKey('removed', $result);
    }

    public function testInstallCategories(): void
    {
        $category = new PermissionCategory('foo category', 'foo_category');

        $pcp = $this->permissionCategoriesProvider;
        $pcp->expects($this->atLeastOnce())
            ->method('getItems')
            ->will($this->returnValue([$category]));

        $result = $this->installer->installCategories();

        $this->assertValidResultStructure($result);
        $this->assertEquals(1, $result['installed']);
        // $this->assertEquals(0, $result['removed']);

        /** @var PermissionCategoryEntity $installedCategory */
        $installedCategory = $this->getLastRecordInDatabase(PermissionCategoryEntity::class);

        $this->assertNotNull($installedCategory);
        $this->assertEquals($category->getName(), $installedCategory->getName());
        $this->assertEquals($category->getTechnicalName(), $installedCategory->getTechnicalName());

        // ---

        $result = $this->installer->installCategories();

        $this->assertValidResultStructure($result);
        $this->assertEquals(0, $result['installed']);
        // $this->assertEquals(0, $result['removed']);
    }

    public function testInstallPermission(): void
    {
        /** @var PermissionCategoryEntity $installedCategory */
        $category = $this->getLastRecordInDatabase(PermissionCategoryEntity::class);

        $permission = new Permission('foo name', 'FOO_ROLE', $category->getTechnicalName(), 'foo description');

        $pp = $this->permissionsProvider;
        $pp->expects($this->atLeastOnce())
           ->method('getItems')
           ->will($this->returnValue([$permission]));

        $result = $this->installer->installPermissions();

        $this->assertValidResultStructure($result);
        $this->assertEquals(1, $result['installed']);
        // $this->assertEquals(0, $result['removed']);

        /** @var PermissionEntity $installedPermission */
        $installedPermission = $this->getLastRecordInDatabase(PermissionEntity::class);

        $this->assertNotNull($installedPermission);
        $this->assertEquals($permission->getName(), $installedPermission->getName());
        $this->assertEquals($permission->getDescription(), $installedPermission->getDescription());
        $this->assertEquals($permission->getRole(), $installedPermission->getRole());
        $this->assertNotNull($installedPermission->getCategory());
        $this->assertEquals($category->getId(), $installedPermission->getCategory()->getId());

        // ---

        $result = $this->installer->installPermissions();

        $this->assertValidResultStructure($result);
        $this->assertEquals(0, $result['installed']);
        // $this->assertEquals(0, $result['removed']);
    }

    public function testNamesStoredInDefaultLocale(): void
    {
        $this->permissionCategoriesProvider
            ->method('getItems')
            ->willReturnCallback(fn (): array => [new PermissionCategory('bar '.$this->locale, 'bar_category')])
        ;
        $this->permissionsProvider
            ->method('getItems')
            ->willReturnCallback(fn (): array => [new Permission('bar '.$this->locale, 'BAR_ROLE', 'bar_category')])
        ;

        $this->installer->installCategories();
        $this->installer->installPermissions();

        $category = self::$em->getRepository(PermissionCategoryEntity::class)->findOneBy([
            'technicalName' => 'bar_category',
        ]);
        $permission = self::$em->getRepository(PermissionEntity::class)->findOneBy(['roleName' => 'BAR_ROLE']);
        $this->assertSame('bar en', $category?->getName());
        $this->assertSame('bar en', $permission?->getName());
        $this->assertSame($category, $permission?->getCategory());
        $this->assertSame('et', $this->locale);
    }

    public function testLegacyRoleRenamed(): void
    {
        $legacy = new PermissionEntity();
        $legacy->setRoleName('OLD_BAZ_ROLE');
        self::$em->persist($legacy);
        self::$em->flush();

        $this->permissionsProvider
            ->method('getItems')
            ->willReturn([new Permission('baz', 'BAZ_ROLE', null, null, ['OLD_BAZ_ROLE'])])
        ;

        $result = $this->installer->installPermissions();

        $this->assertSame(0, $result['installed']);
        $this->assertSame('BAZ_ROLE', $legacy->getRoleName());
        $this->assertSame('baz', $legacy->getName());
        $this->assertNull(self::$em->getRepository(PermissionEntity::class)->findOneBy(['roleName' => 'OLD_BAZ_ROLE']));
    }

    public function testRepeatedItemsInstalledOnce(): void
    {
        $this->permissionCategoriesProvider
            ->method('getItems')
            ->willReturn([new PermissionCategory('qux', 'qux_category'), new PermissionCategory('qux', 'qux_category')])
        ;
        $this->permissionsProvider
            ->method('getItems')
            ->willReturn([new Permission('qux', 'QUX_ROLE'), new Permission('qux', 'QUX_ROLE')])
        ;

        $this->assertSame(1, $this->installer->installCategories()['installed']);
        $this->assertSame(1, $this->installer->installPermissions()['installed']);
        $this->assertCount(1, self::$em->getRepository(PermissionEntity::class)->findBy(['roleName' => 'QUX_ROLE']));
    }
}
