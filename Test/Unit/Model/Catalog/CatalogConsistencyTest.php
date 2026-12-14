<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_Core
 */
declare(strict_types=1);

namespace Maxcode\Core\Test\Unit\Model\Catalog;

use PHPUnit\Framework\TestCase;

/**
 * Vérifie le catalogue livré (etc/catalog.json) contre les paquets présents à côté de Core.
 *
 * Core et les autres modules sont rangés côte à côte, que ce soit dans vendor/maxcode/ ou dans un dossier de
 * dépôts clonés : module-core/, module-bconnect/… Pour chaque entrée dont le paquet est là, le nom Magento
 * (etc/module.xml) et le nom composer doivent être exactement ceux du catalogue, casse comprise.
 */
class CatalogConsistencyTest extends TestCase
{
    private const MODULE_NAME = '/^Maxcode_[A-Z][A-Za-z0-9]*$/';

    /**
     * @return array<int, array<string, mixed>>
     */
    private function entries(): array
    {
        $data = json_decode((string) file_get_contents($this->coreDir() . '/etc/catalog.json'), true);
        $this->assertIsArray($data, 'etc/catalog.json doit être un JSON valide.');

        return (array) ($data['modules'] ?? []);
    }

    private function coreDir(): string
    {
        return dirname(__DIR__, 4);
    }

    public function testEveryEntryHasAWellFormedUniqueModuleName(): void
    {
        $seen = [];
        foreach ($this->entries() as $row) {
            $module = (string) ($row['module'] ?? '');
            $this->assertMatchesRegularExpression(self::MODULE_NAME, $module);
            $this->assertArrayNotHasKey(strtolower($module), $seen, $module . ' figure deux fois.');
            $seen[strtolower($module)] = true;
        }
    }

    public function testCustomerApprovalIsListedAsPaidWithItsFrenchDescription(): void
    {
        $listed = array_column($this->entries(), null, 'module')['Maxcode_CustomerApproval'] ?? null;

        $this->assertNotNull($listed, 'Maxcode_CustomerApproval manque au catalogue.');
        $this->assertSame('maxcode/module-customer-approval', $listed['package']);
        $this->assertSame('paid', $listed['type']);
        $french = (string) file_get_contents($this->coreDir() . '/i18n/fr_FR.csv');
        $this->assertStringContainsString('"' . $listed['description'] . '",', $french);
    }

    public function testModuleAndPackageNamesMatchTheInstalledPackages(): void
    {
        $parent = dirname($this->coreDir());
        $checked = 0;
        foreach ($this->entries() as $row) {
            $module = (string) ($row['module'] ?? '');
            $package = (string) ($row['package'] ?? '');
            $dir = $parent . '/' . basename($package);
            if ($module === 'Maxcode_Core') {
                $dir = $this->coreDir();
            }
            if (!is_file($dir . '/etc/module.xml')) {
                continue;
            }
            $xml = simplexml_load_file($dir . '/etc/module.xml');
            $this->assertNotFalse($xml, $dir . '/etc/module.xml illisible.');
            $this->assertSame(
                (string) $xml->module['name'],
                $module,
                sprintf('Nom du module %s : le catalogue ne reprend pas celui de etc/module.xml.', $package)
            );
            if (is_file($dir . '/composer.json')) {
                $composer = json_decode((string) file_get_contents($dir . '/composer.json'), true);
                $this->assertSame(
                    $composer['name'] ?? null,
                    $package,
                    sprintf('Paquet de %s : le catalogue ne reprend pas le nom de composer.json.', $module)
                );
            }
            $checked++;
        }
        if ($checked <= 1) {
            $this->markTestSkipped('Aucun autre paquet Maxcode à côté de Core : rien à comparer.');
        }
    }
}
