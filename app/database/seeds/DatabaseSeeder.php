<?php

class DatabaseSeeder extends Seeder {

	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run()
	{
		
		Eloquent::unguard();

		$this->call('UsersTableSeeder');
		$this->call('SchoolsTableSeeder');
		$this->call('PermissionsTableSeeder');
		$this->call('RolesTableSeeder');
		$this->call('PermissionRoleTableSeeder');
		$this->call('AssignedRolesTableSeeder');		
		$this->call('ClassesTableSeeder');
		$this->call('DepartmentsTableSeeder');
		$this->call('SectionsTableSeeder');
		$this->call('ShiftsTableSeeder');	
		$this->call('ClasseDepartmentTableSeeder');	
		$this->call('ClasseSectionTableSeeder');
		$this->call('ClasseShiftTableSeeder');		
		$this->call('StudentsTableSeeder');		
		$this->call('AcademicInfosTableSeeder');
		$this->call('AddressInfosTableSeeder');	
		$this->call('MedicalInfosTableSeeder');				
		$this->call('GuardiansTableSeeder');
		$this->call('DesignationCategoriesTableSeeder');	
		$this->call('DesignationsTableSeeder');
		$this->call('SubjectsTableSeeder');	
		$this->call('ClasseSubjectTableSeeder');
		$this->call('ExamsTableSeeder');	
		$this->call('XmparticlesTableSeeder');	
		$this->call('ClasseExamTableSeeder');
		$this->call('ConfigExamParticlesTableSeeder');		
		$this->call('ConfigMarksTableSeeder');		
		$this->call('MarksTableSeeder');	
		$this->call('GradeSystemsTableSeeder');
		$this->call('GradeScalesTableSeeder');
		$this->call('FourthSubjectsTableSeeder');
		$this->call('ParentSubjectsTableSeeder');
		$this->call('PaperSubjectsTableSeeder');
		$this->call('PassPercentageValuesTableSeeder');
		$this->call('ConfigMeritsTableSeeder');
		$this->call('MeritsTableSeeder');
		$this->call('InventSubItemsTableSeeder');		
		$this->call('InventoriesTableSeeder');
		$this->call('IcostsTableSeeder');
		$this->call('PhotosTableSeeder');
		$this->call('PublishResultTableSeeder');
		$this->call('SmsTemplateTableSeeder');
		$this->call('PhonebookCategoryTableSeeder');
		$this->call('PhonebookTableSeeder');
		$this->call('ConfigMessageTableSeeder');
		$this->call('MessageTableSeeder');

	}

}
