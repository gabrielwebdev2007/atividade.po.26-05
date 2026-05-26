<?php
declare(strict_types=1);

// Interface única
interface IReproduzir {
    public function reproduzir(): string;
}

// Classe base
class Midia {
    private string $estilo;
    private string $categoria;

    // Construtor
    public function __construct(string $estilo, string $categoria) {
        $this->estilo = $estilo;
        $this->categoria = $categoria;
    }

    // Getters
    public function getEstilo(): string {
        return $this->estilo;
    }

    public function getCategoria(): string {
        return $this->categoria;
    }
}

// Classe Música
class Musica extends Midia implements IReproduzir {

    public function reproduzir(): string {
        return "Reproduzindo música do estilo " . $this->getEstilo();
    }
}

// Classe Podcast
class Podcast extends Midia implements IReproduzir {

    public function reproduzir(): string {
        return "Reproduzindo podcast da categoria " . $this->getCategoria();
    }
}

// Classe Vídeo Curto
class VideoCurto extends Midia implements IReproduzir {

    public function reproduzir(): string {
        return "Reproduzindo vídeo curto de " . $this->getCategoria();
    }
}

// Objetos
$minhaMusica = new Musica("Rock", "Música");
$meuPodcast  = new Podcast("Nerdcast", "Educação");
$meuVideo    = new VideoCurto("Comédia", "Entretenimento");

// Exibição
echo $minhaMusica->reproduzir() . "\n";
echo $meuPodcast->reproduzir() . "\n";
echo $meuVideo->reproduzir() . "\n";

?>