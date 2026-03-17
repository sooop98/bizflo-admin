<div class="ht-80 bd d-flex align-items-center justify-content-center">
  <nav aria-label="Page navigation">
    <ul class="pagination pagination-basic mg-b-0">

      <?php if (!empty($status)): ?>
        <!-- ✅ AJAX 기반 페이징 (status 필터 활성화 시) -->
        <?php
        $totalPages = ceil($totalCount / $perPage);
        $currentPage = (int) ($currentPage ?? 1);
        ?>

        <?php if ($totalPages <= 1): ?>
          <li class="page-item active">
            <a class="page-link pagenum" href="#">1</a>
          </li>
        <?php else: ?>
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
              <a href="#" class="page-link ajax-page-btn" data-page="<?= $i ?>">
                <?= $i ?>
              </a>
            </li>
          <?php endfor; ?>
        <?php endif; ?>

      <?php else: ?>
        <!-- ✅ 기존 서버 사이드 페이지네이션 (전체 보기 or 검색 등) -->
        <?php if ($pager->getPageCount() <= 1): ?>
          <li class="page-item active">
            <a class="page-link pagenum" href="#">1</a>
          </li>
        <?php else: ?>

          <?php if ($pager->hasPrevious()): ?>
            <li class="page-item">
              <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="First">
                <i class="fa fa-angle-double-left"></i>
              </a>
            </li>
          <?php endif ?>

          <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
              <a class="page-link" href="<?= $link['uri'] ?>">
                <?= $link['title'] ?>
              </a>
            </li>
          <?php endforeach ?>

          <?php if ($pager->hasNext()): ?>
            <li class="page-item">
              <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="Last">
                <i class="fa fa-angle-double-right"></i>
              </a>
            </li>
          <?php endif ?>

        <?php endif ?>
      <?php endif; ?>

    </ul>
  </nav>
</div>