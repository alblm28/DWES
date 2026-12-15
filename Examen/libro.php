<?php

class Libro{

    //constructor

    public function __construct(
        private ?int $id=null,
        private string $titulo,
        private string $autor,
        private string $editorial,
        private string $isbn,
        private string $anio
    ){}
//metodos

public function verNombreyTitulo(): string{
    return "Título: {$this->autitulotor} Autor: {$this->autor}"
}

public function existe():bool{
    return $this->id !== null;
}

//getters y setters
    public function getId(): ?int{
        return $this->id;
    }

    public function setId(?id): void{
        $this->id = $id;
    }

        public function getTitulo(): string{
            return $this->titulo;
        }

        public function setTitulo(string $titulo): void{
            $this->ititulo = $titulo;
        }

            public function getAutor(): string{
            return $this->autor;
        }

        public function setAutor(string $autor): void{
            $this->autor = $autor;
        }

             public function getEditorial(): string{
            return $this->editorial;
        }

        public function setEditorial(string $editorial): void{
            $this->editorial = $editorial;
        }
              public function getIsbn(): string{
            return $this->isbn;
        }

        public function setIsbn(string $isbn): void{
            $this->isbn = $isbn;

        }


        public function getAnio(): string{
            return $this->anio;
        }

        public function setAnio(string $anio): void{
            $this->anio = $anio;
        }
}