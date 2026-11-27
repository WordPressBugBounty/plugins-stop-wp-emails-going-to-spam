<?php return array(
    'root' => array(
        'name' => 'fullworks/stop-wp-emails-going-to-spam',
        'pretty_version' => 'v2.2.3',
        'version' => '2.2.3.0',
        'reference' => '5773de1f61e5480c9e5dab5815dc1fe06dca2980',
        'type' => 'wordpress-plugin',
        'install_path' => __DIR__ . '/../../../',
        'aliases' => array(),
        'dev' => false,
    ),
    'versions' => array(
        'alanef/free_plugin_lib' => array(
            'pretty_version' => '1.3.3',
            'version' => '1.3.3.0',
            'reference' => '4f3405264e05d8788037be2ffbd5791ea12d7f7e',
            'type' => 'library',
            'install_path' => __DIR__ . '/../alanef/free_plugin_lib',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'alanef/wp_autoloader' => array(
            'pretty_version' => 'dev-main',
            'version' => 'dev-main',
            'reference' => 'ab82c9014dd47efbe72cb3612c2a57715bcb212d',
            'type' => 'library',
            'install_path' => __DIR__ . '/../alanef/wp_autoloader',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'dev_requirement' => false,
        ),
        'composer/installers' => array(
            'pretty_version' => 'v1.0.12',
            'version' => '1.0.12.0',
            'reference' => '4127333b03e8b4c08d081958548aae5419d1a2fa',
            'type' => 'composer-installer',
            'install_path' => __DIR__ . '/./installers',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'fullworks/stop-wp-emails-going-to-spam' => array(
            'pretty_version' => 'v2.2.3',
            'version' => '2.2.3.0',
            'reference' => '5773de1f61e5480c9e5dab5815dc1fe06dca2980',
            'type' => 'wordpress-plugin',
            'install_path' => __DIR__ . '/../../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'shama/baton' => array(
            'dev_requirement' => false,
            'replaced' => array(
                0 => '*',
            ),
        ),
    ),
);
