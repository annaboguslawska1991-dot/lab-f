<?php
namespace App\Model; // Sprawdź, czy nie masz tu literówki

class Comments { // Musi być dokładnie tak jak nazwa pliku: Comments.php
    private ?int $id = null;
    private ?int $postId = null;
    private ?string $author = null;
    private ?string $content = null;

    public function getId(): ?int { return $this->id; }
    public function getPostId(): ?int { return $this->postId; }
    public function setPostId(?int $postId): void { $this->postId = $postId; }
    public function getAuthor(): ?string { return $this->author; }
    public function setAuthor(?string $author): void { $this->author = $author; }
    public function getContent(): ?string { return $this->content; }
    public function setContent(?string $content): void { $this->content = $content; }

    public static function fromArray(array $array): self {
        $comment = new self();
        $comment->setPostId($array['post_id'] ?? null);
        $comment->setAuthor($array['author'] ?? null);
        $comment->setContent($array['content'] ?? null);
        return $comment;
    }
}