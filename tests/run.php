<?php
declare(strict_types=1);

$tests = [];
function test(string $name, callable $body): void {
    global $tests;
    $tests[] = [$name, $body];
}
function expectSame(mixed $expected, mixed $actual, string $message = ''): void {
    if ($expected !== $actual) {
        throw new RuntimeException($message ?: 'Expected and actual values differ.');
    }
}
function expectTrue(bool $condition, string $message = ''): void {
    expectSame(true, $condition, $message);
}
function expectThrows(string $class, callable $action): void {
    try { $action(); } catch (Throwable $e) {
        if ($e instanceof $class) { return; }
        throw new RuntimeException('Unexpected exception type: ' . $e::class);
    }
    throw new RuntimeException('Expected exception was not thrown.');
}
$bootstrap = __DIR__ . '/bootstrap.php';
if (!is_file($bootstrap)) {
    fwrite(STDERR, "Create tests/bootstrap.php for your application and TEST database.\n");
    exit(1);
}
require $bootstrap;
foreach (glob(__DIR__ . '/test_*.php') as $file) { require $file; }
if (count($tests) === 0) {
    fwrite(STDERR, "No candidate tests registered.\n");
    exit(1);
}
$failures = 0;
foreach ($tests as [$name, $body]) {
    try { $body(); echo "PASS $name\n"; }
    catch (Throwable $e) {
        ++$failures;
        fwrite(STDERR, "FAIL $name: {$e->getMessage()}\n");
    }
}
echo count($tests) . ' tests; ' . $failures . " failures\n";
exit($failures === 0 ? 0 : 1);
