<?php
/**
 * Static release contract for the PHP 7.4 / FreePBX 16 and 17 baseline.
 * Run directly: php tests/concurrencycount_release_contract.php
 */

$root = dirname(__DIR__);
$module = simplexml_load_file($root . '/module.xml');
if ($module === false) throw new Exception('module.xml does not parse');

function contract_assert($condition, $message) {
	if (!$condition) throw new Exception($message);
}

contract_assert((string)$module->version === '2.3.1', 'Unexpected module version');
contract_assert((string)$module->rawname === 'concurrencycount', 'Unexpected raw module name');
contract_assert((string)$module->publisher === 'FreePBX UK', 'Unexpected publisher');
contract_assert((string)$module->license === 'GPLv3+', 'Unexpected module licence');
contract_assert((string)$module->licenselink === 'https://www.gnu.org/licenses/gpl-3.0.txt', 'Unexpected licence URL');
contract_assert((string)$module->category === 'Reports', 'Unexpected module category');
contract_assert((string)$module->{'more-info'} === 'https://github.com/freepbxUK/concurrencycount', 'Unexpected project URL');
contract_assert(!isset($module->repo), 'Obsolete repository metadata must be removed');
contract_assert(strpos((string)$module->changelog, '*2.3.1 (18 December 2026)* First official FreePBX UK production release of Concurrency Count. This release is distributed as an officially signed .tgz package, the definitive production distribution. Prepared in the official FreePBX UK repository with updated publisher, licensing and release documentation. Metadata and release-preparation changes only; no functional changes.') !== false, 'Dated 2.3.1 signed-production changelog entry mismatch');
contract_assert(strpos((string)$module->changelog, 'no functional changes') !== false, '2.3.1 changelog must identify metadata-only scope');
contract_assert(strpos((string)$module->changelog, '*2.3.0 (19 September 2026)*') !== false, '2.3.0 release date missing');
contract_assert(strpos((string)$module->changelog, '*2.2.2 (18 September 2026)*') !== false, '2.2.2 release date missing');
contract_assert(strpos((string)$module->changelog, '*2.2.1 (17 September 2026)*') !== false, '2.2.1 release date missing');
contract_assert(strpos((string)$module->changelog, '*2.2.0 (15 September 2026)*') !== false, '2.2.0 release date missing');
contract_assert(strpos((string)$module->changelog, '*2.1.1 (28 August 2026)*') !== false, '2.1.1 release date missing');
contract_assert(strpos((string)$module->changelog, '*2.1.0 (27 August 2026)*') !== false, '2.1.0 release date missing');
contract_assert(strpos((string)$module->changelog, '*2.0.1 (27 August 2026)*') !== false, '2.0.1 release history missing');
$mainClass = file_get_contents($root . '/Concurrencycount.class.php');
contract_assert(strpos($mainClass, '@copyright 2026 20 Telecom Ltd (trading as FreePBX UK)') !== false, 'Main PHP copyright attribution mismatch');
contract_assert(strpos($mainClass, 'trading as 20tele.com') === false, 'Main PHP source retains obsolete trading-name attribution');
contract_assert(strpos($mainClass, "const VERSION = '2.3.1';") !== false, 'Fallback PHP version mismatch');
$supported = [];
foreach ($module->supported->version as $version) $supported[] = (string)$version;
contract_assert(in_array('16.0', $supported, true) && in_array('17.0', $supported, true), 'Both supported versions are required');
contract_assert((string)$module->depends->version === '16.0', 'FreePBX minimum version must be 16.0');
$description = (string)$module->description;
foreach (['Live View', 'Live Wall', 'threshold monitoring', 'historical trunk, extension and PBX-wide group reporting', 'GUI/CLI management'] as $descriptionConcept) {
	contract_assert(strpos($description, $descriptionConcept) !== false, 'Install-facing description missing: ' . $descriptionConcept);
}
contract_assert(strpos($description, 'Read-only against asteriskcdrdb') === false, 'Install-facing description must not hide Demo CDR writes behind a blanket read-only claim');
foreach (['framework', 'core', 'cdr', 'pm2'] as $dependency) {
	$found = false;
	foreach ($module->depends->module as $item) {
		if (strpos((string)$item, $dependency . ' ge 16.0.0') === 0) $found = true;
	}
	contract_assert($found, 'Missing dependency: ' . $dependency);
}

$runtimeFiles = [
	'Concurrencycount.class.php', 'Console/Concurrencycount.class.php',
	'Engines/EngineInterface.php', 'Engines/Original.php', 'Engines/Sweep.php',
	'Engines/Registry.php', 'page.concurrencycount.php', 'views/main.php',
	'Analyzers/PeakDetailAnalyser.php', 'Resolvers/FreepbxEntityResolver.php',
	'Services/LiveSnapshotService.php', 'Services/ThresholdService.php',
	'Services/SettingsRepository.php', 'Services/HistoricalGraphService.php',
	'Services/HistoricalRuntimeEstimator.php',
	'Services/HistoricalAssessment.php',
	'Services/HistoricalImpactAssessment.php',
	'Services/HistoricalProcessTelemetry.php',
	'Services/DemoDiskGuard.php',
	'Services/HistoricalCalculationControl.php',
	'Services/CliCancellationControl.php',
	'Services/SystemResourceTelemetry.php',
	'Services/HistoricalResourceLimitException.php',
	'Services/HistoricalMemoryGuard.php',
	'Services/HistoricalReportsService.php',
	'Services/PjsipIdentityService.php',
	'Services/HistoricalCallExclusionService.php',
	'Services/HistoricalCdrEligibility.php',
	'Services/HistoricalCdrAcquisition.php',
	'Services/HistoricalDatabaseCapabilities.php',
	'Services/DemoCleanupService.php',
	'Services/DemoCleanupCoordinator.php',
	'Services/DemoCleanupHeartbeat.php',
	'Services/DemoSyntheticCallCollection.php',
	'Services/CdrgenAdapter.php',
	'lib/cdrgen/src/autoload.php', 'lib/cdrgen/src/Version.php',
	'lib/cdrgen/src/GenerationRequest.php', 'lib/cdrgen/src/GenerationResult.php',
	'lib/cdrgen/src/Generator.php', 'lib/cdrgen/src/TrafficProfile.php',
	'lib/cdrgen/src/TrafficModel.php', 'lib/cdrgen/src/TrunkProfiler.php',
	'lib/cdrgen/src/Random/RandomSource.php', 'lib/cdrgen/src/Random/SeededRandomSource.php',
	'lib/cdrgen/src/Random/HashStreamRandomSource.php',
	'lib/cdrgen/README.md', 'lib/cdrgen/LICENSE',
	'assets/js/date-format.js',
	'Services/HistoricalTelemetryCadence.php',
	'Services/HistoricalResultFloor.php',
	'Services/AlertMonitorCoordinator.php', 'Services/AmiChannelSource.php',
	'Services/AlertOutboxService.php', 'alert-monitor.php', 'alert-mailer.php', 'install.php', 'uninstall.php',
];
foreach ($runtimeFiles as $file) {
	$source = file_get_contents($root . '/' . $file);
	foreach (['str_contains(', 'str_starts_with(', 'str_ends_with(', 'match (', '?->'] as $php8Only) {
		contract_assert(strpos($source, $php8Only) === false, $file . ' contains PHP 8-only syntax: ' . $php8Only);
	}
	contract_assert(!preg_match('/function\s+[A-Za-z_][A-Za-z0-9_]*\s*\([^)]*\|/', $source), $file . ' contains a union type');
}

$readme = file_get_contents($root . '/README.md');
$licenseText = file_get_contents($root . '/LICENSE');
contract_assert(strpos($readme, "# Concurrency Count 2.3.1 for FreePBX 16 and 17") === 0, 'README release heading mismatch');
contract_assert(strpos($readme, '### 2.3.1 (18 December 2026), first official FreePBX UK production release') !== false, 'README 2.3.1 Release History date and heading mismatch');
contract_assert(strpos($readme, 'First official FreePBX UK production release of Concurrency Count.') !== false, 'README must identify 2.3.1 as the first official FreePBX UK production release');
contract_assert(preg_match('/This\s+release is distributed as an officially signed `\.tgz` package, the definitive\s+production distribution\./', $readme) === 1, 'README must identify the officially signed .tgz as the definitive 2.3.1 production distribution');
contract_assert(strpos($readme, 'The official production distribution is an officially signed `.tgz` package.') !== false, 'README release status must define the official signed production distribution');
contract_assert(preg_match('/Signed `\.tgz` packages are the definitive production distribution and the\s+established, recommended method for production installations and updates\./', $readme) === 1, 'README must recommend signed packages for production installation and updates');
$releaseCopy = strtolower($readme . "\n" . (string)$module->changelog);
foreach ([
	'signing is pending',
	'outstanding release step',
	'signed asset is not yet available',
	'once signed, the official production distribution will be',
	'will be distributed as an officially signed',
	'will be signed',
	'will become the official production distribution',
	'when the package is signed',
	'if signing is completed',
	'until signing is complete',
	'awaiting signing',
	'might be signed',
	'may become the official release',
	'could be distributed as a signed package',
	'could be published',
	'prepared for a possible signed release',
] as $speculativeSigningPhrase) {
	contract_assert(strpos($releaseCopy, $speculativeSigningPhrase) === false, 'Release documentation must not describe signed production distribution speculatively: ' . $speculativeSigningPhrase);
}
contract_assert(preg_match('/\b(?:once|when|if)\b[^.\n]{0,100}\b(?:sign(?:ing|ed)?|official production distribution)\b/i', $releaseCopy) === 0, 'Release documentation must not make signed distribution conditional');
contract_assert(preg_match('/(?:signed (?:release )?asset|signed package) (?:has been|was) (?:uploaded|published)/i', $releaseCopy) === 0, 'Release documentation must not claim an asset was uploaded or published');
contract_assert(strpos($readme, 'Signature Status') !== false, 'README signature verification guidance missing');
contract_assert(strpos($readme, 'Release History') !== false, 'README release history heading missing');
contract_assert(strpos($readme, 'https://freepbx.uk/support/') !== false, 'README official support URL missing');
contract_assert(strpos($readme, 'https://github.com/freepbxUK/concurrencycount') !== false, 'README official repository URL missing');
contract_assert(strpos($readme, 'https://github.com/' . 'kierknoby' . '/concurrencycount') === false, 'README retains obsolete project repository URL');
contract_assert(strpos($licenseText, 'Copyright © 20 Telecom Ltd (trading as FreePBX UK).') !== false, 'Main copyright attribution missing');
contract_assert(strpos($licenseText, 'TERMS AND CONDITIONS') !== false && strpos($licenseText, 'END OF TERMS AND CONDITIONS') !== false, 'Complete GPLv3 text missing');
contract_assert(strpos($licenseText, 'lib/cdrgen/LICENSE') !== false, 'Separate upstream CDRgen licence pointer missing');
contract_assert(strpos($readme, 'The Demo acknowledgement gate is a client-side deliberate-use control in addition to the privileged access setting; it is not the security boundary.') !== false, 'README Demo authorisation-boundary explanation missing');
contract_assert(strpos($readme, 'Demo is an optional testing and demonstration facility') !== false && strpos($readme, 'DISABLED by default') !== false, 'README Demo access rationale missing');
contract_assert(strpos($readme, 'fwconsole concurrencycount demo --enable') !== false && strpos($readme, 'fwconsole concurrencycount demo --disable') !== false && strpos($readme, 'fwconsole concurrencycount demo --status') !== false, 'README Demo access commands missing');
contract_assert(strpos($readme, 'administrator/test-PBX feature') === false, 'README must not describe Demo as test-PBX-only');
contract_assert(strpos($readme, 'missing permission/feature gate remains a known limitation') === false, 'README must not retain the obsolete Demo permission limitation');
contract_assert(strpos($readme, 'pre-production checklist') === false, 'README must not retain the obsolete pre-production checklist wording');
contract_assert(preg_match('/Concurrency Count targets FreePBX 16 and 17/', $readme) === 1, 'README compatibility claim for FreePBX 16 and 17 missing');
contract_assert(strpos($readme, 'FreePBX/PBXact ' . '17 only') === false, 'README still excludes FreePBX 16');
echo "Release compatibility contract passed\n";
