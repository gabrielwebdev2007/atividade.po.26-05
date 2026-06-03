<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Midia.php';
use PHPUnit\PHPUnit\IReproduzir;

require_once 'php.po.php'; // ajuste o caminho conforme necessário

final class MidiaTest extends TestCase
{
    public function testMusicaReproduzir(): void
    {
        $musica = new Musica("Rock", "Música");
        $this->assertSame(
            "Reproduzindo música do estilo Rock",
            $musica->reproduzir()
        );
    }

    
    public function testPodcastReproduzir(): void
    {
        $podcast = new Podcast("Nerdcast", "Educação");
        $this->assertSame(
            "Reproduzindo podcast da categoria Educação",
            $podcast->reproduzir()
        );
    }

    public function testVideoCurtoReproduzir(): void
    {
        $video = new VideoCurto("Comédia", "Entretenimento");
        $this->assertSame(
            "Reproduzindo vídeo curto de Entretenimento",
            $video->reproduzir()
        );
    }
}
