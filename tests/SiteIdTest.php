<?php

/**
 * Checks SiteId without a Matomo: php tests/SiteIdTest.php (exit code 1 on a failure).
 */

require __DIR__ . '/../SiteId.php';

use Piwik\Plugins\Usertick\SiteId;

$id = '123e4567-e89b-42d3-a456-426614174000';
$cases = array(
    array('the site ID', $id, $id),
    array('the site ID in upper case with spaces', '  ' . strtoupper($id) . ' ', $id),
    array('the whole install code', '<script async src="https://cdn.usertick.com/s/' . $id . '.js"></script>', $id),
    array('the script address alone', 'https://cdn.usertick.com/s/' . strtoupper($id) . '.js', $id),
    array('an empty value', '', null),
    array('a word', 'usertick', null),
    array('an ID with a character too many', $id . 'a', null),
    array('another site\'s script', '<script src="https://example.org/s/' . $id . '.js"></script>', null),
    array('an array', array($id), null),
    array('null', null, null),
);

$failed = 0;
foreach ($cases as $case) {
    list($name, $input, $expected) = $case;
    $actual = SiteId::fromInput($input);
    if ($actual !== $expected) {
        $failed++;
        echo "FAIL fromInput: $name: expected " . var_export($expected, true) . ', got ' . var_export($actual, true) . "\n";
    } else {
        echo "ok   fromInput: $name\n";
    }
}

foreach (array(array('{{PageUrl}}', true), array($id, false), array(null, false)) as $case) {
    list($input, $expected) = $case;
    if (SiteId::isVariable($input) !== $expected) {
        $failed++;
        echo 'FAIL isVariable: ' . var_export($input, true) . "\n";
    } else {
        echo 'ok   isVariable: ' . var_export($input, true) . "\n";
    }
}

exit($failed ? 1 : 0);
