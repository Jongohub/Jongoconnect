<?php $pager->setSurroundCount(2); ?>

<ul style="display:flex;align-items:center;gap:.25rem;list-style:none;padding:0;margin:0">

    <!-- Previous -->
    <?php if ($pager->hasPrevious()): ?>
    <li>
        <a href="<?= $pager->getPrevious() ?>"
           style="display:flex;align-items:center;justify-content:center;
                  width:34px;height:34px;border-radius:9px;
                  border:1.5px solid var(--border);background:var(--surface);
                  color:var(--text-muted);text-decoration:none;transition:background .15s"
           onmouseover="this.style.background='var(--bg)'"
           onmouseout="this.style.background='var(--surface)'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
    </li>
    <?php endif; ?>

    <!-- Page numbers -->
    <?php foreach ($pager->links() as $link): ?>
    <li>
        <a href="<?= $link['uri'] ?>"
           style="display:flex;align-items:center;justify-content:center;
                  min-width:34px;height:34px;border-radius:9px;padding:0 .5rem;
                  font-size:.82rem;font-weight:600;text-decoration:none;
                  border:1.5px solid <?= $link['active'] ? 'var(--blue)' : 'var(--border)' ?>;
                  background:<?= $link['active'] ? 'var(--blue)' : 'var(--surface)' ?>;
                  color:<?= $link['active'] ? '#fff' : 'var(--text-muted)' ?>;
                  transition:background .15s,border-color .15s"
           <?php if (!$link['active']): ?>
           onmouseover="this.style.background='var(--bg)'"
           onmouseout="this.style.background='var(--surface)'"
           <?php endif; ?>>
            <?= $link['title'] ?>
        </a>
    </li>
    <?php endforeach; ?>

    <!-- Next -->
    <?php if ($pager->hasNext()): ?>
    <li>
        <a href="<?= $pager->getNext() ?>"
           style="display:flex;align-items:center;justify-content:center;
                  width:34px;height:34px;border-radius:9px;
                  border:1.5px solid var(--border);background:var(--surface);
                  color:var(--text-muted);text-decoration:none;transition:background .15s"
           onmouseover="this.style.background='var(--bg)'"
           onmouseout="this.style.background='var(--surface)'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </li>
    <?php endif; ?>

</ul>
