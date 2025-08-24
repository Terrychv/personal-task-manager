<?php

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tasks')]
class Task{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description= null;

    #[ORM\Column(type: 'string', length: 50)]
    private string $status;

    
    private $dueDate;

    private $priority;

    private $category;

    private $createdAt;

    private $labels;

    private $user;

    
    
}