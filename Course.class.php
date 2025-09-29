<?php

class Course{
	private $materia;
	private $professor;
	private $faculdade;
	private $qtdAlunos;
	private $periodo;
	
	#region Sets
	public function set_materia($materia){
		$this->materia = $materia;
	}
	
	public function set_professor($professor){
		$this->professor = $professor;
	}
	
	public function set_faculdade($faculdade){
		$this->faculdade = $faculdade;
	}
	
	public function set_qtdAlunos($qtdAlunos){
		$this->qtdAlunos = $qtdAlunos;
	}
	
	public function set_periodo($periodo){
		$this->periodo = $periodo;
	}
	#endregion
	
	#region Gets
	public function get_materia(){
		return $this->materia;
	}
	
	public function get_professor(){
		return $this->professor;
	}
	
	public function get_faculdade(){
		return $this->faculdade;
	}
	
	public function get_qtdAlunos(){
		return $this->qtdAlunos;
	}
	
	public function get_periodo(){
		return $this->periodo;
	}
	#endregion
}
?>