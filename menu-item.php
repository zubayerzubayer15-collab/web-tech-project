<?php

<div class="container">

<h1><?= htmlspecialchars($item['name']) ?></h1>

<p><?= htmlspecialchars($item['description']) ?></p>

<h3>Price: ৳<?= $item['price'] ?></h3>

<hr>

<h2>Reviews</h2>

<div id="review-list">

<?php foreach($reviews as $review): ?>

<div class="review-card">

    <strong><?= htmlspecialchars($review['name']) ?></strong>

    <p><?= htmlspecialchars($review['comment']) ?></p>

    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review['user_id']): ?>

        <button class="delete-review"
                data-id="<?= $review['id'] ?>">
                Delete
        </button>

    <?php endif; ?>

</div>

<?php endforeach; ?>

</div>

<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'member'): ?>

<form id="reviewForm">

    <input type="hidden" id="menu_item_id" value="<?= $id ?>">

    <textarea id="comment" placeholder="Write Review"></textarea>

    <button type="submit">Post Review</button>

</form>

<?php else: ?>

<p>Please login as member to post review.</p>

<?php endif; ?>

</div>

<?php include 'app/views/layouts/footer.php'; ?>