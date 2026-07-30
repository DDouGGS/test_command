<?php
/*
    TestCommand = Comando de teste.
*/

namespace test_command;

use test_command\purposes\Tests;
use test_command\purposes\TestsInterface;
use test_command\purposes\Archives;
use test_command\purposes\ArchivesInterface;
use test_command\purposes\Breakpoints;
use test_command\purposes\BreakpointsInterface;

abstract class TC
{
    protected static $tests = null;
    protected static $archives = null;
    protected static $breakpoints = null;

    public function __construct()
    {
        self::setArchives(new Archives());
        self::setBreakpoints(new Breakpoints());
        self::setTests(new Tests());
    }

    /**
     * Method existsTests
     *
     * @return void
     */
    private static function existsBreakpoints()
    {
        return static::$breakpoints instanceof Breakpoints ? true : false;
    }

    public static function halt($output = array(), $condition = true)
    {
        self::getBreakpoints()->halt($output, $condition);
    }

    public static function begin($output = array(), $condition = true)
    {
        self::getBreakpoints()->begin($output, $condition);
    }

    public static function rollback($output = array(), $condition = true)
    {
        self::getBreakpoints()->rollback($output, $condition);
    }

    /**
     * Method existsTests
     *
     * @return void
     */
    private static function existsTests()
    {
        return static::$tests instanceof Tests ? true : false;
    }

    /**
     * Method testing
     *
     * @param array  $configs [explicite description]
     * @param string $test [explicite description]
     *
     * @return void
     */
    public static function testing($configs = null, $test = null)
    {
        self::getTests()->testing($configs, $test);
    }

    /**
     * Method assertBool
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertBool($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertBool($callback, $title);
    }

    /**
     * Method assertString
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertString($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertString($callback, $title);
    }

    /**
     * Method assertInt
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertInt($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertInt($callback, $title);
    }
    /**
     * Method assertFloat
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertFloat($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertFloat($callback, $title);
    }

    /**
     * Method assertArray
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertArray($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertArray($callback, $title);
    }

    /**
     * Method assertObject
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertObject($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertObject($callback, $title);
    }

    /**
     * Method assertResource
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * .
     */
    public static function assertResource($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertResource($callback, $title);
    }

    /**
     * Method assertRegExp
     *
     * @param string    $regex [explicite description]
     * @param string    $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     * 
     */
    public static function assertRegExp($regex, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertRegExp($regex, $callback, $title);
    }

    /**
     * Method assertEmpty
     *
     * @param bool $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertEmpty($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertEmpty($callback, $title);
    }

    /**
     * Method assertEquals
     *
     * @param mixed $equal [explicite description]
     * @param mixed $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertEquals($equal, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertEquals($equal, $callback, $title);
    }

    /**
     * Method assertDiffs
     *
     * @param mixed $diff [explicite description]
     * @param mixed $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertDiff($diff, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertDiff($diff, $callback, $title);
    }

    /**
     * Method assertFalse
     *
     * @param bool $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertFalse($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertFalse($callback, $title);
    }

    /**
     * Method assertFileExists
     *
     * @param string $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertFileExists($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertFileExists($callback, $title);
    }

    /**
     * Method assertGreaterThan
     *
     * @param int $term [explicite description]
     * @param int $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertGreaterThan($term, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertGreaterThan($term, $callback, $title);
    }

    /**
     * Method assertGreaterThanOrEqual
     *
     * @param int $term [explicite description]
     * @param int $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertGreaterThanOrEqual($term, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertGreaterThanOrEqual($term, $callback, $title);
    }

    /**
     * Method assertInstanceOf
     *
     * @param mixed $instancia [explicite description]
     * @param mixed $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertInstanceOf($instancia, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertInstanceOf($instancia, $callback, $title);
    }

    /**
     * Method assertLessThan
     *
     * @param int $term [explicite description]
     * @param int $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertLessThan($term, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertLessThan($term, $callback, $title);
    }

    /**
     * Method assertLessThanOrEqual
     *
     * @param int $term [explicite description]
     * @param int $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertLessThanOrEqual($term, $callback, $title = __FUNCTION__)
    {
        self::getTests()->assertLessThanOrEqual($term, $callback, $title);
    }

    /**
     * Method assertNull
     *
     * @param mixed $callback [explicite description]
     * @param bool $condition [explicite description]
     *
     * @return void
     */
    public static function assertNull($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertNull($callback, $title);
    }

    /**
     * Method assertTrue
     *
     * @param Closure   $callback [explicite description]
     * @param bool      $condition [explicite description]
     *
     * @return void
     */
    public static function assertTrue($callback, $title = __FUNCTION__)
    {
        self::getTests()->assertTrue($callback, $title);
    }

    /**
     * Method existsTests
     *
     * @return void
     */
    private static function existsArchives()
    {
        return static::$archives instanceof Archives ? true : false;
    }

    /**
     * Method getTests
     *
     * @return Tests
     */
    private static function getTests()
    {
        if (!self::existsTests()) {
            self::setTests(new \test_command\purposes\Tests());
        }
        return self::$tests;
    }

    /**
     * Set the value of tests
     *
     * @return  void
     */
    private static function setTests($tests)
    {
        if (isset($tests) && !empty($tests)) self::$tests = $tests;
    }

    /**
     * Method getArchives
     *
     * @return Archives
     */
    private static function getArchives()
    {
        if (!self::existsArchives()) {
            self::setArchives(new Archives());
        }
        return self::$archives;
    }

    /**
     * Set the value of archives
     *
     * @return  void
     */
    private static function setArchives($archives)
    {
        if (isset($archives) && !empty($archives)) self::$archives = $archives;
    }

    /**
     * Method getBreakpoints
     *
     * @return Breakpoints
     */
    private static function getBreakpoints()
    {
        if (!self::existsBreakpoints()) {
            self::setBreakpoints(new Breakpoints());
        }
        return self::$breakpoints;
    }

    /**
     * Set the value of breakpoints
     *
     * @return  void
     */
    private static function setBreakpoints($breakpoints)
    {
        if (isset($breakpoints) && !empty($breakpoints)) self::$breakpoints = $breakpoints;
    }
}
