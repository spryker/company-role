<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CompanyRole\Business;

use Spryker\Zed\CompanyRole\Business\CompanyUserValidator\CompanyUserRoleValidator;
use Spryker\Zed\CompanyRole\Business\CompanyUserValidator\CompanyUserRoleValidatorInterface;
use Spryker\Zed\CompanyRole\Business\Model\CompanyRole;
use Spryker\Zed\CompanyRole\Business\Model\CompanyRoleInterface;
use Spryker\Zed\CompanyRole\Business\Model\CompanyRolePermissionReader;
use Spryker\Zed\CompanyRole\Business\Model\CompanyRolePermissionReaderInterface;
use Spryker\Zed\CompanyRole\Business\Model\CompanyRolePermissionWriter;
use Spryker\Zed\CompanyRole\Business\Model\CompanyRolePermissionWriterInterface;
use Spryker\Zed\CompanyRole\Business\Reader\CompanyRoleReader;
use Spryker\Zed\CompanyRole\Business\Reader\CompanyRoleReaderInterface;
use Spryker\Zed\CompanyRole\Business\Reader\PredefinedCompanyRoleReader;
use Spryker\Zed\CompanyRole\Business\Reader\PredefinedCompanyRoleReaderInterface;
use Spryker\Zed\CompanyRole\Business\Validator\CompanyRoleValidator;
use Spryker\Zed\CompanyRole\Business\Validator\CompanyRoleValidatorInterface;
use Spryker\Zed\CompanyRole\CompanyRoleDependencyProvider;
use Spryker\Zed\CompanyRole\Dependency\Facade\CompanyRoleToPermissionFacadeInterface;
use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;

/**
 * @method \Spryker\Zed\CompanyRole\Persistence\CompanyRoleRepositoryInterface getRepository()
 * @method \Spryker\Zed\CompanyRole\Persistence\CompanyRoleEntityManagerInterface getEntityManager()
 * @method \Spryker\Zed\CompanyRole\CompanyRoleConfig getConfig()
 */
class CompanyRoleBusinessFactory extends AbstractBusinessFactory
{
    public function createCompanyRole(): CompanyRoleInterface
    {
        return new CompanyRole(
            $this->getRepository(),
            $this->getEntityManager(),
            $this->createCompanyRolePermissionWriter(),
            $this->getConfig(),
            $this->getPermissionFacade(),
            $this->createCompanyRoleValidator(),
            $this->getCompanyRolePostSavePlugins(),
        );
    }

    public function createCompanyRoleReader(): CompanyRoleReaderInterface
    {
        return new CompanyRoleReader($this->getRepository());
    }

    public function createPredefinedCompanyRoleReader(): PredefinedCompanyRoleReaderInterface
    {
        return new PredefinedCompanyRoleReader($this->getConfig());
    }

    public function createCompanyRoleValidator(): CompanyRoleValidatorInterface
    {
        return new CompanyRoleValidator(
            $this->getRepository(),
            $this->getPermissionFacade(),
        );
    }

    public function createCompanyRolePermissionWriter(): CompanyRolePermissionWriterInterface
    {
        return new CompanyRolePermissionWriter(
            $this->createCompanyRolePermissionReader(),
            $this->getEntityManager(),
        );
    }

    public function createCompanyRolePermissionReader(): CompanyRolePermissionReaderInterface
    {
        return new CompanyRolePermissionReader($this->getRepository());
    }

    public function getPermissionFacade(): CompanyRoleToPermissionFacadeInterface
    {
        return $this->getProvidedDependency(CompanyRoleDependencyProvider::FACADE_PERMISSION);
    }

    /**
     * @return array<\Spryker\Zed\CompanyRoleExtension\Dependency\Plugin\CompanyRolePostSavePluginInterface>
     */
    public function getCompanyRolePostSavePlugins(): array
    {
        return $this->getProvidedDependency(CompanyRoleDependencyProvider::PLUGINS_COMPANY_ROLE_POST_SAVE);
    }

    public function createCompanyUserRoleValidator(): CompanyUserRoleValidatorInterface
    {
        return new CompanyUserRoleValidator(
            $this->getRepository(),
        );
    }
}
