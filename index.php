<?php
$posts = [
    [
        'author' => 'John',
        'image' => 'https://picsum.photos/800/900?random=1',
        'content' => 'This is one of my favorite photos I’ve taken recently.',
        'tags' => ['photography', 'creative', 'art'],
        'likes' => 6546,
        'comments' => [
            ['author' => 'Jane', 'content' => 'This looks amazing! 😍'],
            ['author' => 'Mike', 'content' => 'You always take great shots 🔥']
        ]
    ],
    [
        'author' => 'Jane',
        'image' => 'https://picsum.photos/800/900?random=2',
        'content' => 'Couldn’t resist sharing this one — love how it turned out.',
        'tags' => ['sunset', 'nature', 'aesthetic'],
        'likes' => 7978,
        'comments' => [
            ['author' => 'John', 'content' => 'This looks straight out of a magazine 😍'],
            ['author' => 'Mike', 'content' => 'Perfect colors and vibe 💫']
        ]
    ],
    [
        'author' => 'Mike',
        'image' => 'https://picsum.photos/800/900?random=3',
        'content' => 'Captured this moment and couldn’t be happier with it.',
        'tags' => ['travel', 'adventure', 'explore'],
        'likes' => 5646,
        'comments' => [
            ['author' => 'Jane', 'content' => 'That light is unreal! 🌞'],
            ['author' => 'John', 'content' => 'You really nailed the timing 😎'],
            ['author' => 'Penny', 'content' => 'I love the way you look at the sky 🌞']
        ]
    ]
];

$stories = [
    ['name' => 'John', 'image' => 'https://picsum.photos/60?random=1'],
    ['name' => 'Jane', 'image' => 'https://picsum.photos/60?random=2'],
    ['name' => 'Mike', 'image' => 'https://picsum.photos/60?random=3'],
    ['name' => 'Penny', 'image' => 'https://picsum.photos/60?random=4'],
    ['name' => 'Jenny', 'image' => 'https://picsum.photos/60?random=5'],
    ['name' => 'Jessica', 'image' => 'https://picsum.photos/60?random=6']
];

?>

<!doctype html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Mini Instagram</title>

    <style>
        body {
            min-height: 100vh;
            background: #000000;
            font-family: 'Poppins', sans-serif;
        }

        .post {
            background-color: #000000;
            margin: 20px auto;
            max-width: 480px;
            overflow: hidden;
            color: #ffffff;
        }

        .post-header {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .profile-placeholder {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: #bcb8b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }

        .post img {
            width: 100%;
            display: block;
        }

        .post-icons {
            font-size: 20px;
            padding: 10px 15px 5px;
        }

        .post-icons i {
            margin-right: 15px;
            cursor: pointer;
        }

        .post-body {
            padding: 0 15px 10px;
        }

        .likes {
            font-weight: bold;
            margin-bottom: 6px;
        }

        .tags {
            color: #0d6efd;
            margin-top: 5px;
        }

        .comments {
            color: #8a8a8a;
        }

        .comment {
            font-size: 14px;
            margin-bottom: 3px;
        }

        .menu {
            position: fixed;
            top: 0;
            left: 0;
            color: #fff;
            padding: 30px;
            border-right: 1px solid #262626;
            height: 100vh;
        }

        .menu h3 {
            margin-bottom: 50px;
        }

        .nav {
            gap: 30px;
            font-size: 15px;
        }

        .nav a {
            color: #fff;
            text-decoration: none;
        }

        .nav i {
            margin-right: 10px;
            font-size: 23px;
        }

        .hr {
            border-top: 1px solid #8a8a8a;
            margin: auto;
            width: 31%;
        }

        .stories {
            display: flex;
            gap: 25px;
            padding: 50px 0;
            margin-left: 0;
            justify-content: center;
        }

        .story-item {
            text-align: center;
        }

        .story-item img {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            border: 3px solid #18650a;
            padding: 2px;
            object-fit: cover;
        }

        .story-item p {
            font-size: 15px;
            color: white;
            margin-top: 10px;
        }

    </style>
</head>
<body>

<div class="stories">
    <?php foreach ($stories as $story): ?>
        <div class="story-item">
            <img src="<?= $story['image'] ?>" alt="Story">
            <p><?= $story['name'] ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div class="menu">
    <h3>Instagram</h3>
    <div class="nav flex-column">
        <a href="#"><i class="bi bi-house-door" ></i><strong>Home</strong></a>
        <a href="#"><i class="bi bi-search"></i>Search</a>
        <a href="#"><i class="bi bi-compass"></i>Explore</a>
        <a href="#"><i class="bi bi-camera-reels"></i>Reels</a>
        <a href="#"><i class="bi bi-send"></i>Messages</a>
        <a href="#"><i class="bi bi-heart"></i>Notifications</a>
        <a href="#"><i class="bi bi-plus-square"></i>Creat</a>
        <a href="#"><i class="bi bi-person-circle"></i>Profile</a>
    </div>
</div>

<?php foreach ($posts as $post): ?>
    <div class="post">
        <div class="post-header">
            <div class="profile-placeholder">
                +
            </div>
            <div>
                <strong><?= $post['author'] ?></strong>
            </div>
        </div>
        <img src="<?= $post['image'] ?>" alt="Post image">
        <div class="post-icons">
            <i class="bi bi-heart"></i>
            <i class="bi bi-chat"></i>
            <i class="bi bi-send"></i>
            <i class="bi bi-bookmark float-end"></i>
        </div>
        <div class="post-body">
            <p class="likes"><?= number_format($post['likes'], 0, ',', ' ') ?> likes</p>
            <p><strong><?= $post['author'] ?> </strong><?= $post['content'] ?></p>
            <p class="tags"><?php foreach ($post['tags'] as $tag): ?>
                    #<?= $tag ?>&nbsp;
                <?php endforeach; ?>
            </p>
            <p class="comments"><small>View all <?= count($post['comments']) ?> comments</small></p>
            <?php foreach ($post['comments'] as $comment): ?>
                <p class="comment"><b><?= $comment['author'] ?></b> <?= $comment['content'] ?></p>
            <?php endforeach; ?>
        </div>
    </div>
    <hr class="hr">
<?php endforeach; ?>

</body>
</html>
