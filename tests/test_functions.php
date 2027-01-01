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

check('formatDate empty date is a dash, not 1970', formatDate(''), '—');
check('formatDate null date is a dash, not 1970', formatDate(null), '—');
check('formatDate invalid date is a dash, not 1970', formatDate('not-a-date'), '—');
check('formatDate array date is a dash', formatDate(['2026-01-01']), '—');
check('formatDate future date shows the date, not now',
    formatDate(date('Y-m-d H:i:s', time() + 172800)),
    date('Y/m/d', time() + 172800));
check('formatDate now is now', formatDate(date('Y-m-d H:i:s')), 'الآن');
check('formatDate two hours ago', formatDate(date('Y-m-d H:i:s', time() - 7200)), '2 ساعة');
check('formatDate old date is Y/m/d', formatDate('2020-03-04 05:06:07'), '2020/03/04');

exit($failures === 0 ? 0 : 1);
