<?php

class Car
{
    
 //property( access modify public or private or protect)

    public  $brand = "BMW";

    private $ownerName = "Mg Mg";

    protected $carNo="ES1345";


    //method
    public function drive()
    {
        echo "Car is driving";
    }


    public function break()
    {
        echo "Car is Break";
    }
//private property
    public function getName(){
        return $this->ownerName;
    }

    //protected
    public function getCarNo(){
        return $this->carNo;
    }
}


// (new Car())->drive();//Instantiation //creating object process
// (new Car())->break();


//Instantiation//creating object process

$car= new Car();// create object

// echo $car->brand;
// echo $car->break ();
// echo $car->drive ();//this ius function
// $carOne=new Car();

// echo $carOne->brand;//property

// echo $car->ownerNam;//property
echo $car->getName();//private

echo $car->getCarNo();//protected