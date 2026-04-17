<?php $this->assign('title', 'UTM List'); ?>

<style>
    .utm-tree,
    .utm-tree ul {
        list-style: none;
        margin: 0;
        padding-left: 16px;
    }
    .utm-tree > li {
        margin-bottom: 8px;
    }
    .utm-children {
        margin-left: 0;
        padding-left: 16px;
    }
    .utm-node {
        font-family: Arial, sans-serif;
        font-size: 16px;
        display: inline-block;
        padding: 2px 4px;
        border-radius: 3px;
    }
    .utm-tree summary {
        cursor: pointer;
        list-style: none;
        display: inline-block;
    }
    .utm-tree summary::-webkit-details-marker {
        display: none;
    }
    .utm-tree summary::marker {
        content: '';
    }
    .utm-tree summary:hover,
    .utm-tree .utm-node:hover {
        background-color: #e6f2ff;
    }
    .utm-tree details {
        margin-bottom: 4px;
    }
    .paginator {
        margin-top: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .paginator a {
        text-decoration: none;
        color: #2f85ae;
    }
    .paginator a:hover {
        text-decoration: underline;
    }
</style>

<?php if (empty($tree)): ?>
    <p>Данных нет.</p>
<?php else: ?>
    <p>Показано источников: <?php echo (int)$sourceCount; ?> из <?php echo (int)$sourceTotal; ?></p>
    <ul class="utm-tree">
        <?php foreach ($tree as $source => $mediums): ?>
            <li>
                <details>
                    <summary class="utm-node"><?php echo h($source); ?></summary>
                    <ul class="utm-children">
                        <?php foreach ($mediums as $medium => $campaigns): ?>
                            <li>
                                <details>
                                    <summary class="utm-node"><?php echo h($medium); ?></summary>
                                    <ul class="utm-children">
                                        <?php foreach ($campaigns as $campaign => $contents): ?>
                                            <li>
                                                <details>
                                                    <summary class="utm-node"><?php echo h($campaign); ?></summary>
                                                    <ul class="utm-children">
                                                        <?php foreach ($contents as $content => $terms): ?>
                                                            <li>
                                                                <details>
                                                                    <summary class="utm-node"><?php echo h($content); ?></summary>
                                                                    <ul class="utm-children">
                                                                        <?php foreach ($terms as $term => $flag): ?>
                                                                            <li><span class="utm-node"><?php echo h($term); ?></span></li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                </details>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </details>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </details>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<nav class="paginator">
    <?php if ($page > 1): ?>
        <a href="/statistics/utm/list?page=<?php echo (int)($page - 1); ?>">« Назад</a>
    <?php endif; ?>
    <span>Страница <?php echo (int)$page; ?> из <?php echo (int)$pageCount; ?></span>
    <?php if ($page < $pageCount): ?>
        <a href="/statistics/utm/list?page=<?php echo (int)($page + 1); ?>">Вперёд »</a>
    <?php endif; ?>
</nav>
