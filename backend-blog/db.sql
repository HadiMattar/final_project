 INSERT INTO users (id, name, email) VALUES
    (1, 'Alice Johnson', 'alice@example.com'),
    (2, 'Bob Smith', 'bob@example.com'),
    (3, 'Charlie Brown', 'charlie@example.com');

    INSERT INTO posts (id, title, content, user_id) VALUES
    (1, 'Welcome to the blog', 'This is the first post on this blog!', 1),
    (2, 'Another post', 'Sharing some thoughts in this post.', 2),
    (3, 'More content', 'Here is some more content.', 1);

    INSERT INTO comments (id, content, post_id, user_id) VALUES
    (1, 'Great post, thanks for sharing!', 1, 2),
    (2, 'Interesting read!', 1, 3),
    (3, 'I agree with your points.', 2, 1);
    