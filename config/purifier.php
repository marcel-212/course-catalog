
<?php

return [
    'encoding'           => 'UTF-8',
    'finalize'           => true,
    'ignoreNonStrings'   => false,
    'cachePath'          => storage_path('app/purifier'),
    'cacheFileMode'      => 0755,

    'settings' => [
        'default' => [
            'HTML.Doctype'             => 'HTML 4.01 Transitional',

            'HTML.Allowed'             => 'p,br,h1,h2,h3,strong,b,em,i,u,s,blockquote,ol,ul,li,pre[class],code,a[href|title|target|rel],img[src|alt|width|height],iframe[src|width|height|frameborder|allowfullscreen|title],div[class],span[class|style],table[style],thead,tbody,tfoot,tr,td[colspan|rowspan|style],th[colspan|rowspan|style]',

            'CSS.AllowedProperties'    => 'color,background-color,font-size,font-weight,font-style,text-decoration,text-align',

            'HTML.SafeIframe'          => true,
            'URI.SafeIframeRegexp'     => '%^https://(www\.youtube\.com/embed/|youtube\.com/embed/|player\.vimeo\.com/video/)%',

            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty'   => true,
        ],

        'test' => [
            'Attr.EnableID' => 'true',
        ],

        'youtube' => [
            'HTML.SafeIframe'      => true,
            'URI.SafeIframeRegexp' => '%^https://(www\.youtube\.com/embed/|youtube\.com/embed/|player\.vimeo\.com/video/)%',
        ],

        'custom_definition' => [
            'id'    => 'html5-definitions',
            'rev'   => 1,
            'debug' => false,

            'elements' => [
                ['section', 'Block', 'Flow', 'Common'],
                ['nav', 'Block', 'Flow', 'Common'],
                ['article', 'Block', 'Flow', 'Common'],
                ['aside', 'Block', 'Flow', 'Common'],
                ['header', 'Block', 'Flow', 'Common'],
                ['footer', 'Block', 'Flow', 'Common'],

                ['address', 'Block', 'Flow', 'Common'],
                ['hgroup', 'Block', 'Required: h1 | h2 | h3', 'Common'],

                ['figure', 'Block', 'Optional: (figcaption, Flow) | (Flow, figcaption) | Flow', 'Common'],
                ['figcaption', 'Inline', 'Flow', 'Common'],

                ['s', 'Inline', 'Inline', 'Common'],
                ['var', 'Inline', 'Inline', 'Common'],
                ['sub', 'Inline', 'Inline', 'Common'],
                ['sup', 'Inline', 'Inline', 'Common'],
                ['mark', 'Inline', 'Inline', 'Common'],
                ['wbr', 'Inline', 'Empty', 'Core'],

                ['ins', 'Block', 'Flow', 'Common', [
                    'cite' => 'URI',
                    'datetime' => 'CDATA',
                ]],

                ['del', 'Block', 'Flow', 'Common', [
                    'cite' => 'URI',
                    'datetime' => 'CDATA',
                ]],
            ],

            'attributes' => [
                ['iframe', 'allowfullscreen', 'Bool'],
            ],
        ],

        'custom_attributes' => [
            ['a', 'target', 'Enum#_blank,_self,_target,_top'],
        ],

        'custom_elements' => [
            ['u', 'Inline', 'Inline', 'Common'],
        ],
    ],
];
