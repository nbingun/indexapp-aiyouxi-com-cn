<?php

function renderLinkCard(string $url, array $data): string
{
    $defaults = [
        'title' => '爱游戏',
        'description' => '探索最新游戏资讯与互动体验',
        'image' => '',
        'icon' => '🎮',
    ];

    $config = array_merge($defaults, $data);

    $title = htmlspecialchars($config['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $description = htmlspecialchars($config['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeIcon = htmlspecialchars($config['icon'], ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $imageHtml = '';
    if (!empty($config['image'])) {
        $safeImage = htmlspecialchars($config['image'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $imageHtml = sprintf('<img src="%s" alt="%s" class="link-card-image" loading="lazy" />', $safeImage, $title);
    }

    $html = <<<HTML
<div class="link-card">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer" class="link-card-link">
        <div class="link-card-content">
            <span class="link-card-icon">{$safeIcon}</span>
            <div class="link-card-text">
                <h3 class="link-card-title">{$title}</h3>
                <p class="link-card-description">{$description}</p>
            </div>
        </div>
        {$imageHtml}
    </a>
</div>
HTML;

    return $html;
}

function renderAiyouxiCard(): string
{
    $url = 'https://indexapp-aiyouxi.com.cn';
    $data = [
        'title' => '爱游戏',
        'description' => '汇聚热门手游、端游与社区动态',
        'icon' => '🕹️',
    ];

    return renderLinkCard($url, $data);
}

function renderCustomCard(string $title, string $description, string $icon = '🔗'): string
{
    $url = 'https://indexapp-aiyouxi.com.cn';
    $data = [
        'title' => $title,
        'description' => $description,
        'icon' => $icon,
    ];

    return renderLinkCard($url, $data);
}

function renderCardList(array $items): string
{
    $cards = '';
    foreach ($items as $item) {
        $url = $item['url'] ?? 'https://indexapp-aiyouxi.com.cn';
        $data = [
            'title' => $item['title'] ?? '爱游戏',
            'description' => $item['description'] ?? '',
            'icon' => $item['icon'] ?? '🎲',
            'image' => $item['image'] ?? '',
        ];
        $cards .= renderLinkCard($url, $data);
    }

    return sprintf('<div class="link-card-list">%s</div>', $cards);
}

function renderDefaultCard(): string
{
    return renderLinkCard(
        'https://indexapp-aiyouxi.com.cn',
        [
            'title' => '爱游戏',
            'description' => '欢迎来到爱游戏平台，发现无限乐趣',
            'icon' => '🎯',
        ]
    );
}