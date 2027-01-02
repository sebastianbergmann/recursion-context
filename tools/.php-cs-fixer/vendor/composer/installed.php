<?php return array(
    'root' => array(
        'name' => '__root__',
        'pretty_version' => '7.0.x-dev',
        'version' => '7.0.9999999.9999999-dev',
        'reference' => 'fd497e2df7242d24296763d43b618b3b627bc8cd',
        'type' => 'library',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        '__root__' => array(
            'pretty_version' => '7.0.x-dev',
            'version' => '7.0.9999999.9999999-dev',
            'reference' => 'fd497e2df7242d24296763d43b618b3b627bc8cd',
            'type' => 'library',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'friendsofphp/php-cs-fixer' => array(
            'dev_requirement' => true,
            'replaced' => array(
                0 => 'v3.96.2',
            ),
        ),
        'php-cs-fixer/shim' => array(
            'pretty_version' => 'v3.96.2',
            'version' => '3.96.2.0',
            'reference' => 'c4317d5b58c618aa242936edfe42bef0f17e83a7',
            'type' => 'application',
            'install_path' => __DIR__ . '/../php-cs-fixer/shim',
            'aliases' => array(),
            'dev_requirement' => true,
        ),
    ),
);
