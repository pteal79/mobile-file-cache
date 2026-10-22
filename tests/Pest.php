<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use PTeal79\MobileFileCache\Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature', 'Unit');
