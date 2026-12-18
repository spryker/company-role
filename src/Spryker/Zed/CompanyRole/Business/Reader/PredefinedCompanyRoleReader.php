<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\CompanyRole\Business\Reader;

use Spryker\Zed\CompanyRole\CompanyRoleConfig;

class PredefinedCompanyRoleReader implements PredefinedCompanyRoleReaderInterface
{
    public function __construct(protected CompanyRoleConfig $companyRoleConfig)
    {
    }

    /**
     * @return array<\Generated\Shared\Transfer\CompanyRoleTransfer>
     */
    public function getPredefinedCompanyRoles(): array
    {
        return $this->companyRoleConfig->getPredefinedCompanyRoles();
    }
}
