<?php
class Student
{
    private string $studentID;
    public string $fullName;
    public string $gender ;
    public string $Year;    
    public float $scoreCSS;
    public float $scoreHTML ;
    public float  $scorePHP ;

    public function __construct(string $studentID, string $fullName, string $gender, string $year, string $scoreCSS, string $scoreHTML, string $scorePHP){
        $this->studentID = $studentID;      
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->Year = $year;
        $this->scoreCSS = $scoreCSS;
        $this->scoreHTML = $scoreHTML;
        $this->scorePHP = $scorePHP;
    }
    public function _getTotalScore():float{
        return $this->scoreHTML + $this->scorePHP + $this->scoreCSS;

    
}