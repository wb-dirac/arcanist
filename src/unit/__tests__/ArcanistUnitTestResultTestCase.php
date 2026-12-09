<?php

final class ArcanistUnitTestResultTestCase extends PhutilTestCase {

  public function testConsoleRendererHandlesOptionalFields() {
    $renderer = new ArcanistUnitConsoleRenderer();

    $pass = id(new ArcanistUnitTestResult())
      ->setName('passing-test')
      ->setResult(ArcanistUnitTestResult::RESULT_PASS)
      ->setDuration(65.5)
      ->setUserData('hidden success details');
    $pass_output = $renderer->renderUnitResult($pass);
    $this->assertTrue(strpos($pass_output, 'passing-test') !== false);
    $this->assertTrue(strpos($pass_output, '1m05s') !== false);
    $this->assertFalse(strpos($pass_output, 'hidden success details') !== false);

    $fail = id(new ArcanistUnitTestResult())
      ->setName('failing-test')
      ->setResult(ArcanistUnitTestResult::RESULT_FAIL)
      ->setUserData('failure details');
    $this->assertTrue(
      strpos($renderer->renderUnitResult($fail), 'failure details') !== false);

    $no_details = id(new ArcanistUnitTestResult())
      ->setName('no-details')
      ->setResult(ArcanistUnitTestResult::RESULT_FAIL);
    $this->assertTrue(
      strpos($renderer->renderUnitResult($no_details), 'no-details') !== false);
  }

  public function testCoverageMerges() {
    $cases = array(
      array(
        'coverage' => array(),
        'expect' => null,
      ),
      array(
        'coverage' => array(
          'UUUNCNC',
        ),
        'expect' => 'UUUNCNC',
      ),
      array(
        'coverage' => array(
          'UUCUUU',
          'UUUUCU',
        ),
        'expect' => 'UUCUCU',
      ),
      array(
        'coverage' => array(
          'UUCCCU',
          'UUUCCCNNNC',
        ),
        'expect' => 'UUCCCCNNNC',
      ),
    );

    foreach ($cases as $case) {
      $input = $case['coverage'];
      $expect = $case['expect'];

      $actual = ArcanistUnitTestResult::mergeCoverage($input);

      $this->assertEqual($expect, $actual);
    }
  }

}
