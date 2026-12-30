<?php
/** Standalone checks: php tests/test_functions.php */
require_once __DIR__ . '/../includes/functions.php';

$failures = 0;
function check($label, $actual, $expected) {
    global $failures;
    if ($actual !== $expected) {
        $failures++;
        echo "FAIL {$label}: expected " . var_export($expected, true)
            . ", got " . var_export($actual, true) . "\n";
    } else {
        echo "ok   {$label}\n";
    }
}

check('sanitize escapes html', sanitize(' <b>"x"</b> '), '&quot;x&quot;');
check('sanitize array input fails to empty string', sanitize(['<b>x</b>']), '');
check('sanitize null fails to empty string', sanitize(null), '');
check('sanitize object fails to empty string', sanitize(new stdClass()), '');
check('sanitize number stays string', sanitize(42), '42');
check('sanitizeHtml array input fails to empty string', sanitizeHtml(['x']), '');
check('strlen on sanitized query cannot crash', strlen(sanitize($_GET['q'] ?? ['a'])), 0);

exit($failures === 0 ? 0 : 1);
