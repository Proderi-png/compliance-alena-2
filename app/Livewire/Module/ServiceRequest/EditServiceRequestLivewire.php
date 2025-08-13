<?php

namespace App\Livewire\Module\ServiceRequest;

use Livewire\Component;
use App\Services\ServiceRequests;

use Filament\Forms;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Filament\Forms\Components\Section as Card;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Support\Enums\Alignment;
use App\Services\CompaniesService;

use Filament\Forms\Get;

class EditServiceRequestLivewire extends Component implements Forms\Contracts\HasForms
{

    use Forms\Concerns\InteractsWithForms;

    public $serviceRequest;

    public $is_combo_services = false;

    public $uniqid;

    public $type_service = [];
    public $type_combo = "";
    public $name_of_the_evaluated = '';
    public $identification_number = '';
    public $workstation = '';
    public $phone_1 = '';
    public $phone_2 = '';
    public $address = '';
    public $city = '';
    public $type_of_test = '';
    public $cost_center = '';
    public $customer_comment = '';
    public $formats;
    public $financial_state_file = "";
    public $other_file = "";
    public $inspektor_file = "";
    public $knowledge_format_file = "";
    public $bank_certification_file = "";
    public $commercial_references_file = "";
    public $rut_file = "";
    public $Other = "";
    public $identification_document_file = "";
    public $shareholding_composition_file = "";
    public $chamber_commerce_file = "";
    public $statement_income_file = "";
    public $counterparty = "";
    public $type_document = '';
    public $person_type = '';
    public $members = [];

    public $newServiceRequest;
    public $urlAPI = '';

    public $array = [];
    public $options = [
        "Proveedor" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ]
        ],
        "Cliente" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ]
        ],
        "Contratista" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ]
        ],
        "Empleado" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "Cliente DDI" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "credit_application_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "payment_slip_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "credit_application_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "payment_slip_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "Saneamiento" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "other_file" => [
                    "required" => true,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "other_file" => [
                    "required" => true,
                    "visible" => true
                ]
            ],
        ],
        "prepago de obligacion" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "other_file" => [
                    "required" => true,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "other_file" => [
                    "required" => true,
                    "visible" => true
                ]
            ],
        ],
        "Accionista" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "beneficiario" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "Asesor Externo" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "Aliado Comercial" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "Proveedor no Recurrente" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => true,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => false
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
        "Otros" => [
            "Natural" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
            "Juridica" => [
                "identification_document_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "rut_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "chamber_commerce_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "financial_state_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "shareholding_composition_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "statement_income_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "commercial_references_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "bank_certification_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "knowledge_format_file" => [
                    "required" => false,
                    "visible" => true
                ],
                "other_file" => [
                    "required" => false,
                    "visible" => true
                ]
            ],
        ],
    ];

    public function mount($id)
    {
        $this->serviceRequest   = ServiceRequests::getServiceRequest($id);
        $this->uniqid           = $this->serviceRequest->code;
        $this->form->fill([
            'type_service'              => $this->serviceRequest->type_service,
            'name_of_the_evaluated'     => $this->serviceRequest->name_of_the_evaluated,
            'identification_number'     => $this->serviceRequest->identification_number,
            'workstation'               => $this->serviceRequest?->workstation,
            'phone_1'                   => $this->serviceRequest?->phone_1,
            'phone_2'                   => $this->serviceRequest?->phone_2,
            'address'                   => $this->serviceRequest?->address,
            'city'                      => $this->serviceRequest?->city,
            'type_of_test'              => $this->serviceRequest?->polygraphRequest?->type_of_test,
            'cost_center'               => $this->serviceRequest?->vettingRequest?->cost_center,
            'customer_comment'          => $this->serviceRequest->customer_comment,
            'type_document'             => $this->serviceRequest->type_document,
            'person_type'               => $this->serviceRequest->person_type,
            'counterparty'              => $this->serviceRequest->counterparty,
            'financial_state_file' => $this->serviceRequest->formats['financial_state_file'] ?? null,
            'chamber_commerce_file' => $this->serviceRequest->formats['chamber_commerce_file'] ?? null,
            'shareholding_composition_file' => $this->serviceRequest->formats['shareholding_composition_file'] ?? null,
            'statement_income_file' => $this->serviceRequest->formats['statement_income_file'] ?? null,
            'commercial_references_file' => $this->serviceRequest->formats['commercial_references_file'] ?? null,
            'bank_certification_file' => $this->serviceRequest->formats['bank_certification_file'] ?? null,
            'knowledge_format_file' => $this->serviceRequest->formats['knowledge_format_file'] ?? null,
            'other_file' => $this->serviceRequest->formats['other_file'] ?? null,
            'identification_document_file' => $this->serviceRequest->formats['identification_document_file'] ?? null,
            'rut_file' => $this->serviceRequest->formats['rut_file'] ?? null,
            'members' => $this->serviceRequest->members ?? [],
        ]);
    }

    protected function getFormSchema(): array
    {
        return [

            Card::make()
                ->schema([
                    Radio::make('type_service')
                        ->label('Tipo de servicio')
                        ->reactive()
                        ->options(function () {
                            return Auth::user()->hasRole('Oficial de Cumplimiento')
                                ? array('Debida Diligencia' => 'Debida Diligencia')
                                : CompaniesService::pluckService(Auth::user()->company->id);
                        })
                        ->hint('Escoja los servicios necesarios, de forma individual.')
                        ->hintIcon('heroicon-s-information-circle')
                        ->required()
                ]),
            Fieldset::make('Información del evaluado')
                ->columns(2)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([

                    Select::make('type_document')
                        ->label('Tipo de documento')
                        ->options(['Cedula De Ciudadania' => 'Cedula de Ciudadania', 'Nit' => 'NIT', 'Permiso De Permanencia' => 'Permiso de Permanencia', 'Personas Expuestas Políticamente' => 'Personas expuestas políticamente'])
                        ->reactive()
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->dehydrateStateUsing(function ($state) {
                            $this->type_document = Str::title($state);
                        }),

                    TextInput::make('identification_number')
                        ->label('Número de identificación')
                        ->required()
                        ->numeric()
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->reactive(),

                    TextInput::make('name_of_the_evaluated')
                        ->label('Nombre del evaluado')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->required()
                        ->reactive()
                        ->dehydrateStateUsing(function ($state) {
                            $this->name_of_the_evaluated = Str::title($state);
                        }),

                    Select::make('person_type')
                        ->label('Tipo de Persona')
                        ->options(['Natural' => 'Natural', 'Juridica' => 'Juridica'])
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->reactive()
                        ->dehydrateStateUsing(function ($state) {
                            $this->person_type = Str::title($state);
                        }),
                    Select::make('counterparty')
                        ->label('Contra Parte')
                        ->options([
                             'Proveedor' => 'Proveedor',
                            'Cliente' => 'Cliente',
                            'Empleado' => 'Empleado',
                            'Accionista' => 'Accionista',
                            'Contratista' => 'Contratista',
                            'beneficiario' => 'beneficiario ',
                            'Cliente DDI' => 'Cliente DDI',
                            'Saneamiento' => 'Saneamiento / Compra de Cartera',
                            'prepago de obligacion' => 'Prepago de Obligacion',
                            'Proveedor no Recurrente' => 'Proveedor no Recurrente',
                            'Aliado Comercial' => 'Aliado Comercial',
                            'Asesor Externo' => 'Asesor Externo',
                            'Otros' => 'Otros'
                        ])
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->reactive()
                        ->dehydrateStateUsing(function ($state) {
                            $this->counterparty = Str::title($state);
                        }),

                    TextInput::make('Other')
                        ->label('Otros')
                        ->reactive()
                        ->hidden(
                            fn(Get $get) =>
                            $get('counterparty') != 'Otros'
                        ),

                    TextInput::make('workstation')
                        ->label('Cargo')
                        ->rules(['regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->reactive()
                        ->dehydrateStateUsing(function ($state) {
                            $this->workstation = Str::title($state);
                        }),

                    TextInput::make('city')
                        ->label('Ciudad')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                        ->datalist([
                            'Barranquilla',
                            'Santa Marta',
                            'Valledupar',
                            'Cartagena',
                            'Medellin',
                            'Bogóta',
                        ])
                        ->required(
                            fn(Get $get) =>
                            $this->validatesRequired([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->hidden(
                            fn(Get $get) =>
                            $this->validatesHidden([
                                'Debida Diligencia',
                            ], $get)
                        )
                        ->reactive()
                        ->dehydrateStateUsing(function ($state) {
                            $this->city = Str::title($state);
                        }),

                ]),

            Repeater::make('members')
                ->label('Miembros Adicionales')
                ->reactive()
                ->hidden(fn(Get $get) =>
                $get('person_type') != 'Juridica')
                ->schema([

                    Select::make('type_document')
                        ->label('Tipo de Documento')
                        ->options(['Cedula de Ciudadania' => 'Cedula de Ciudadania', 'NIT' => 'NIT', 'Permiso de Permanencia' => 'Permiso de Permanencia', 'Personas expuestas políticamente' => 'Personas expuestas políticamente']),
                    TextInput::make('identification_number')
                        ->label('Numero de Identificacion'),
                    TextInput::make('name')
                        ->label('Nombre Completo'),
                    Select::make('role')
                        ->label('Rol')
                        ->options([
                            'representante legal ' => 'Representante legal ',
                            'accionista ' => 'Accionista ',
                            'junta directiva' => 'Junta directiva',
                            'maximo organo' => 'Maximo organo',
                            'apoderado' => 'Apoderado',
                            'revisor fiscal' => 'Revisor fiscal',
                        ])
                ])
                ->columns(4)
                ->createItemButtonLabel('Agregar Miembro')
                ->reorderable(false)
                ->default($this->members)
                ->addActionAlignment(Alignment::Start),



            Card::make()
                ->schema([
                    Fieldset::make('Documentos')
                        ->columns(3)
                        ->extraAttributes(['class' => 'bg-white'])
                        ->schema([
                            FileUpload::make('identification_document_file')
                                ->label('Documento de identidad')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->default($this->serviceRequest->formats['identification_document_file'] ?? null)
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('identification_document_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'identification_document_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'identification_document_file')['visible']),
                            FileUpload::make('rut_file')
                                ->label('RUT')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('rut_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'rut_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'rut_file')['visible']),
                            FileUpload::make('chamber_commerce_file')
                                ->label('Archivo de cámara de comercio')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('chamber_commerce_file-');
                                })
                                ->reactive()
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'chamber_commerce_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'chamber_commerce_file')['visible']),
                            FileUpload::make('financial_state_file')
                                ->label('Archivo de estado financiero')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('financial_state_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->reactive()
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'financial_state_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'financial_state_file')['visible']),
                            FileUpload::make('shareholding_composition_file')
                                ->label('Certificado de composición accionaria')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('shareholding_composition_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->reactive()
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'shareholding_composition_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'shareholding_composition_file')['visible']),
                            FileUpload::make('statement_income_file')
                                ->label('Archivo de declaración de renta(ultimo año)')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('statement_income_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->reactive()
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'statement_income_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'statement_income_file')['visible']),
                            FileUpload::make('commercial_references_file')
                                ->label('Archivo de referencias comerciales')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('commercial_references_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->reactive()
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'commercial_references_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'commercial_references_file')['visible']),
                            FileUpload::make('bank_certification_file')
                                ->label('Archivo de certificación bancaria')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('bank_certification_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->reactive()
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'bank_certification_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'bank_certification_file')['visible']),
                            FileUpload::make('knowledge_format_file')
                                ->label('Archivo de formato de conocimiento')
                                ->disk('local')
                                ->reactive()
                                ->required()
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('knowledge_format_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'knowledge_format_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'knowledge_format_file')['visible']),
                            FileUpload::make('credit_application_file')
                                ->label('Solicitud de Crédito')
                                ->disk('local')
                                ->reactive()
                                ->required()
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('credit_application_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'credit_application_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'credit_application_file')['visible']),
                            FileUpload::make('payment_slip_file')
                                ->label('Volante de pago')
                                ->disk('local')
                                ->reactive()
                                ->required()
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('payment_slip_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'payment_slip_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'payment_slip_file')['visible']),
                            FileUpload::make('other_file')
                                ->label('Otros Archivos')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('other_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'other_file')['required'])
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'other_file')['visible']),
                        ]),
                    Fieldset::make('Comentarios')
                        ->columns(1)
                        ->extraAttributes(['class' => 'bg-white'])
                        ->schema([
                            Textarea::make('customer_comment')
                                ->label('Escriba su Comentario')
                                ->rows(3)
                                ->cols(3)
                                ->minLength(2)
                                ->maxLength(255)
                                ->reactive(),
                        ]),

                ])->hidden(
                    fn(Get $get) =>
                    $get('type_service') == [] &&
                        $get('type_combo') == ''
                ),
        ];
    }

    public function createjson()
    {
        $array = [];
        if ($this->chamber_commerce_file != "") {
            $array['chamber_commerce_file'] = $this->savefile($this->chamber_commerce_file);
        }
        if ($this->financial_state_file != "") {
            $array['financial_state_file'] = $this->savefile($this->financial_state_file);
        }
        if ($this->shareholding_composition_file != "") {
            $array['shareholding_composition_file'] = $this->savefile($this->shareholding_composition_file);
        }
        if ($this->statement_income_file != "") {
            $array['statement_income_file'] = $this->savefile($this->statement_income_file);
        }
        if ($this->identification_document_file != "") {
            $array['identification_document_file'] = $this->savefile($this->identification_document_file);
        }
        if ($this->rut_file != "") {
            $array['rut_file'] = $this->savefile($this->rut_file);
        }
        if ($this->commercial_references_file != "") {
            $array['commercial_references_file'] = $this->savefile($this->commercial_references_file);
        }
        if ($this->bank_certification_file != "") {
            $array['bank_certification_file'] = $this->savefile($this->bank_certification_file);
        }
        if ($this->knowledge_format_file != "") {
            $array['knowledge_format_file'] = $this->savefile($this->knowledge_format_file);
        }
        if ($this->inspektor_file != "") {
            $array['inspektor_file'] = $this->savefile($this->inspektor_file);
        }
        if ($this->other_file != "") {
            $array['other_file'] = $this->savefile($this->other_file);
        }

        return $array;
    }

    public function savefile($file)
    {
        $folderPath = 'CONSULTORES/' . $this->serviceRequest->user->company->name . "/" . date('Y') . "/" . date('m') . "/" . $this->name_of_the_evaluated . "/Formatos";
        $link = ServiceRequests::uploadFile($file, $folderPath);
        return $link;
    }
    private function getFileUploadOptions(Get $get, string $file_name): array
    {
        $counterparty = $get('counterparty');
        $person_type = $get('person_type');

        if (
            isset($this->options[$counterparty]) &&
            isset($this->options[$counterparty][$person_type]) &&
            isset($this->options[$counterparty][$person_type][$file_name])
        ) {
            return $this->options[$counterparty][$person_type][$file_name];
        }

        return [
            'visible' => false,
            'required' => false,
        ];
    }

    private function validatesFileuploadHidden(Get $get, array $values1, string $column1, ?array $values2 = null, ?string $column2 = null): bool
    {
        $isValid = in_array($get($column1), $values1);

        if ($values2 !== null && $column2 !== null) {
            $isValid = $isValid && in_array($get($column2), $values2);
        }

        return !$isValid;
    }
    public function submit()
    {
        $this->form->getState();
        $this->save();
        $message = "Solicitud de servicio actualizada con éxito.";
        return redirect()->route('ope.service-request.index')->with('success', $message);
    }

    private function save(): void
    {
        $value = $this->type_service;
        $this->create($value);
    }


    /**
     * Insertar registros en la base de datos
     */
    private function create($type_service)
    {
        $fotmatos = $this->createjson();

        if ($this->counterparty != 'otros') {

            $contraparte = $this->counterparty;
        } else {
            $contraparte = $this->Other;
        }

        $this->serviceRequest->update([
            'type_service' => $type_service,
            'code' => $this->uniqid,
            'counterparty' => $contraparte,
            'name_of_the_evaluated' => $this->name_of_the_evaluated,
            'identification_number' => $this->identification_number,
            'type_document' => $this->type_document,
            'person_type' => $this->person_type,
            'workstation' => $this->workstation,
            'phone_1' => $this->phone_1,
            'phone_2' => $this->phone_2,
            'address' => $this->address,
            'city' => $this->city,
            'customer_comment' => $this->customer_comment,
            'status' => 'Pendiente',
            'user_id' => Auth::user()->id,
            'members' => $this->members,
            'formats' => $fotmatos
        ]);
    }

    /**
     *
     * $types_services es el conjunto de servicios en los que
     * una pregunta se debe mostrar, si un servicio no está
     * en esté array, entonces se entiende que dicha pregunta
     * se debe ocultar.
     *
     * $get es para obtener el array de servicios que el usuario
     * selecciono
     */
    private function validatesHidden($types_services, Get $get)
    {
        return !in_array($get('type_service'), $types_services);
    }

    private function validatesRequired($types_services = [], Get $get)
    {
        return in_array($get('type_service'), $types_services);
    }

    // Validar si un campo es requerido
    private function validateRequired($type_service, Get $get)
    {
        if (in_array($type_service, $get('type_service'))) {
            return true;
        }

        return false;
    }

    public function placeholder()
    {
        return <<<HTML
            <div class="xl:px-10 2xl:px-20">


                    <div class="w-full mx-auto p-6 bg-white rounded-lg shadow-md">
                    <!-- Título del formulario -->
                    <div class="h-8 bg-gray-200 rounded w-3/4 mb-6 animate-pulse"></div>

                    <!-- Campo de entrada grande -->
                    <div class="h-10 bg-gray-200 rounded w-full mb-6 animate-pulse"></div>

                    <!-- Casillas de verificación o opciones -->
                    <div class="space-y-4 mb-6">
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                    </div>

                    <!-- Botones -->
                    <div class="flex space-x-4">
                        <div class="h-10 bg-gray-200 rounded w-20 flex-auto animate-pulse"></div>
                        <div class="h-10 bg-gray-200 rounded w-20 flex-auto animate-pulse"></div>
                    </div>
                    </div>

            </div>
            HTML;
    }
    public function render()
    {
        return view('livewire.module.servicerequest.edit-service-request-livewire');
    }
}
