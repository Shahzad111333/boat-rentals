<?php

namespace AppBundle\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class Boat
 * @package AppBundle\Entity
 *
 * @ORM\Table(name="boat")
 * @ORM\Entity(repositoryClass="AppBundle\Repository\BoatRepository")
 *
 */
class Boat
{
    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(type="integer", options={"unsigned":true})
     * @ORM\GeneratedValue(strategy="AUTO")
     *
     */
    protected $id;

    /**
     * @var string
     *
     * @ORM\Column(type="string", length=64, nullable=true)
     * @Assert\NotBlank(message="This value {{ value }} should not be blank.")
     */
    protected $name;

    /**
     * @var integer
     *
     * @ORM\Column(type="integer", nullable=true)
     *
     */
    protected $length;

    /**
     * @var int
     *
     * @ORM\Column(type="integer", nullable=true)
     *
     */
    protected $year;

    /**
     * @var string
     *
     * @Assert\Type("string")
     *
     * @ORM\Column(name="color", type="string", nullable=false)
     */
    protected $color;


    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }


    /**
     * @return string|null
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     * @return Boat
     */
    public function setName( $name)
    {
        $this->name = $name;

        return $this;
    }

    /**
    * @return int|null
    */
    public function getLength()
    {
        return $this->length;
    }

    /**
     * @param integer $length
     * @return Boat
     */
    public function setLength($length)
    {
        $this->length = $length;

        return $this;
    }

 /**
  * @return int|null
  */
    public function getYear()
    {
        return $this->year;
    }

    /**
     * @param int|null $year
     * @return Boat
     */
    public function setYear( $year)
    {
        $this->year = $year;

        return $this;
    }

    /**
    * @return string|null
    */
    public function getColor()
    {
        return $this->color;
    }

    /**
     * @param string|null $color
     * @return Boat
     */
    public function setColor( $color)
    {
        $this->color = $color;

        return $this;
    }

    public function __toString() {

        return ( $this->id ) ? $this->getName(): 'Boat';

    }

}