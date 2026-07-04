<?php

use Tests\TestCase;

/**
 * Bind seluruh feature test ke application test case Laravel.
 */
pest()->extend(TestCase::class)
    ->in('Feature');
