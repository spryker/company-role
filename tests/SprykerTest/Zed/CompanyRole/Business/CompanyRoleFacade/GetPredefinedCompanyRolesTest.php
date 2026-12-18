<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\CompanyRole\Business\CompanyRoleFacade;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CompanyRoleTransfer;
use Generated\Shared\Transfer\PermissionCollectionTransfer;
use Generated\Shared\Transfer\PermissionTransfer;
use SprykerTest\Zed\CompanyRole\CompanyRoleBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CompanyRole
 * @group Business
 * @group CompanyRoleFacade
 * @group GetPredefinedCompanyRolesTest
 * Add your own group annotations below this line
 */
class GetPredefinedCompanyRolesTest extends Unit
{
    protected const string ROLE_NAME_ADMINISTRATOR = 'Administrator';

    protected const string ROLE_NAME_BUYER = 'Buyer';

    protected const string PERMISSION_KEY = 'AddCartItemPermissionPlugin';

    protected CompanyRoleBusinessTester $tester;

    public function testReturnsTheConfiguredPredefinedCompanyRoles(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('getPredefinedCompanyRoles', [
            (new CompanyRoleTransfer())->setName(static::ROLE_NAME_ADMINISTRATOR)->setIsDefault(true),
            (new CompanyRoleTransfer())
                ->setName(static::ROLE_NAME_BUYER)
                ->setPermissionCollection((new PermissionCollectionTransfer())->addPermission((new PermissionTransfer())->setKey(static::PERMISSION_KEY))),
        ]);

        // Act
        $companyRoleTransfers = $this->tester->getFacade()->getPredefinedCompanyRoles();

        // Assert
        $this->assertCount(2, $companyRoleTransfers);
        $this->assertSame(static::ROLE_NAME_ADMINISTRATOR, $companyRoleTransfers[0]->getName());
        $this->assertTrue($companyRoleTransfers[0]->getIsDefault());
        $this->assertSame(static::ROLE_NAME_BUYER, $companyRoleTransfers[1]->getName());
        $this->assertSame(static::PERMISSION_KEY, $companyRoleTransfers[1]->getPermissionCollectionOrFail()->getPermissions()->offsetGet(0)->getKey());
    }
}
