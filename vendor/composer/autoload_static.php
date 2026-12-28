<?php

namespace Composer\Autoload;

class ComposerStaticInitd359baac21f520c04e608f4eed750560
{
    public static $prefixLengthsPsr4 = array (
        'G' => 
        array (
            'Gregwar\\Captcha\\' => 16,
        ),
        'P' => 
        array (
            'PHPMailer\\PHPMailer\\' => 20,
        ),
        'F' => 
        array (
            'FormGuide\\PHPFormValidator\\' => 27,
            'FormGuide\\Handlx\\' => 17,
        ),
    );

    public static $prefixDirsPsr4 = array (
        'Gregwar\\Captcha\\' => 
        array (
            0 => __DIR__ . '/..' . '/gregwar/captcha',
        ),
        'PHPMailer\\PHPMailer\\' => 
        array (
            0 => __DIR__ . '/..' . '/phpmailer/phpmailer/src',
        ),
        'FormGuide\\PHPFormValidator\\' => 
        array (
            0 => __DIR__ . '/..' . '/FormGuide/PHPFormValidator/src',
        ),
        'FormGuide\\Handlx\\' => 
        array (
            0 => __DIR__ . '/../..' . '/src',
        ),
    );

    public static $classMap = array();

    public static function getInitializer(ClassLoader $loader)
    {
        return \Closure::bind(function () use ($loader) {
            $loader->prefixLengthsPsr4 = ComposerStaticInitd359baac21f520c04e608f4eed750560::$prefixLengthsPsr4;
            $loader->prefixDirsPsr4 = ComposerStaticInitd359baac21f520c04e608f4eed750560::$prefixDirsPsr4;
            $loader->classMap = ComposerStaticInitd359baac21f520c04e608f4eed750560::$classMap;

        }, null, ClassLoader::class);
    }
}
