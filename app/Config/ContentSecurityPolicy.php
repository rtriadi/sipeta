<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class ContentSecurityPolicy extends BaseConfig
{
    public bool $reportOnly = false;
    public ?string $reportURI = null;
    public ?string $reportTo = null;
    public bool $upgradeInsecureRequests = false;

    /** @var list<string>|string|null */
    public $defaultSrc = 'self';

    /** @var list<string>|string */
    public $scriptSrc = ['self', 'https://cdn.jsdelivr.net'];

    /** @var list<string>|string */
    public array|string $scriptSrcElem = ['self', 'https://cdn.jsdelivr.net'];

    /** @var list<string>|string */
    public array|string $scriptSrcAttr = 'none';

    /** @var list<string>|string */
    public $styleSrc = ['self', 'https://cdn.jsdelivr.net', 'https://fonts.googleapis.com'];

    /** @var list<string>|string */
    public array|string $styleSrcElem = ['self', 'https://cdn.jsdelivr.net', 'https://fonts.googleapis.com'];

    /** @var list<string>|string */
    public array|string $styleSrcAttr = 'unsafe-inline';

    /** @var list<string>|string */
    public $imageSrc = ['self', 'data:', 'blob:'];

    /** @var list<string>|string|null */
    public $baseURI = 'self';

    /** @var list<string>|string */
    public $childSrc = 'self';

    /** @var list<string>|string */
    public $connectSrc = ['self', 'https://cdn.jsdelivr.net'];

    /** @var list<string>|string */
    public $fontSrc = ['self', 'https://cdn.jsdelivr.net', 'https://fonts.gstatic.com', 'data:'];

    /** @var list<string>|string */
    public $formAction = 'self';

    /** @var list<string>|string|null */
    public $frameAncestors = ['self', 'https://pa-gorontalo.go.id', 'https://www.pa-gorontalo.go.id'];

    /** @var list<string>|string|null */
    public $frameSrc = 'none';

    /** @var list<string>|string|null */
    public $mediaSrc = 'self';

    /** @var list<string>|string */
    public $objectSrc = 'none';

    /** @var list<string>|string|null */
    public $manifestSrc = 'self';

    /** @var list<string>|string */
    public array|string $workerSrc = 'none';

    /** @var list<string>|string|null */
    public $pluginTypes;

    /** @var list<string>|string|null */
    public $sandbox;

    public string $styleNonceTag = '{csp-style-nonce}';
    public string $scriptNonceTag = '{csp-script-nonce}';
    public bool $autoNonce = true;
}
