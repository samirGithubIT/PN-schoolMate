<?php
require_once("security.php");
class Mypdfreports extends Security{
	function __construct(){
		parent::__construct();
		// Load models
		$this->load->model('common_model');
		$this->load->library('m_pdf');
	}
	
	function create_pdf_customer_list($type)
	{
		//ini_set('memory_limit','128M'); // boost the memory limit if it's low
		$data = '';
		$data['type'] = $type;
 		$data['records'] = $this->common_model->select_by_all('customers','type',$type);
		//load the view, pass the variable and do not show it but "save" the output into $html variable
		$html=$this->load->view('reports/pdf_customer_list', $data, true); 

		$pdfFileName = $type;
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_item_list()
	{
		$data = '';
		$data['records'] = $this->common_model->get_items_for_print('items');
		$html=$this->load->view('reports/pdf_item_list', $data, true); 

		$pdfFileName = 'item_list';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_supplier_list()
	{
		$data = '';
		$data['records'] = $this->common_model->select_all_2('supplier');
		$html=$this->load->view('reports/pdf_supplier_list', $data, true); 

		$pdfFileName = 'supplier_list';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_order_list()
	{
		$data = '';
		$invoice_no = $this->session->userdata('invoice_no');
		$from_date = $this->session->userdata('from_date');
		$to_date = $this->session->userdata('to_date');
		$this->load->model('dashboard_model');

		$data['records'] = $this->dashboard_model->select_all_invoices($invoice_no,$from_date,$to_date);
		$html=$this->load->view('reports/pdf_order_list', $data, true); 

		$pdfFileName = 'order_list(Invoices)';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_sales_list()
	{
		$data = '';
		$memo_no = $this->session->userdata('memo_no_p');
		$customer_id = $this->session->userdata('customer_id');
		$from_date = $this->session->userdata('from_date');
		$to_date = $this->session->userdata('to_date');
		$this->load->model('sales_model');

		$data['records'] =$this->sales_model->select_all_sales($memo_no,$customer_id,$from_date,$to_date);
		$html=$this->load->view('reports/pdf_sales_list', $data, true); 

		$pdfFileName = 'sales_list(Memo)';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_office_expenses()
	{
		$data = '';
		$from_date = $this->session->userdata('from_date');
		$to_date = $this->session->userdata('to_date');
		$this->load->model('sales_model');

		$data['records'] =$this->sales_model->select_all_office_expenses($from_date,$to_date);
		$html=$this->load->view('reports/pdf_office_expenses', $data, true); 

		$pdfFileName = 'office_expenses';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_company_payments()
	{
		$data = '';
		$supplier_id = $this->session->userdata('supplier_id');
		$from_date = $this->session->userdata('from_date');
		$to_date = $this->session->userdata('to_date');
		$this->load->model('sales_model');

		$data['records'] = $this->sales_model->select_all_payments($supplier_id,$from_date,$to_date);
		$html=$this->load->view('reports/pdf_company_payments', $data, true); 

		$pdfFileName = 'company_payments';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_money_receipts()
	{
		$data = '';
		$customer_id = $this->session->userdata('customer_id');
		$from_date = $this->session->userdata('from_date');
		$to_date = $this->session->userdata('to_date');
		$this->load->model('sales_model');

		$data['records'] = $this->sales_model->select_all_money_receipt($customer_id,$from_date,$to_date);
		$html=$this->load->view('reports/pdf_money_receipts', $data, true); 

		$pdfFileName = 'money_receipts';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}

	function create_pdf_all_sales_client($customer_id)
	{
		$this->load->model('customers_model');
		
		$data['customer_info'] = $this->common_model->select_by('customers','auto_id',$customer_id);
		$data['records'] = $this->customers_model->get_all_sales_by_cus_id($customer_id);
		$html=$this->load->view('reports/pdf_all_sales_client', $data, true); 

		$pdfFileName = 'all_sales_client';
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html);
		$pdf->Output($pdfFileName, "D"); 
	}
}
/* End of file mypdfreports.php */
/* Location: ./controllers/mypdfreports.php */