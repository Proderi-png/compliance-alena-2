<?php

namespace App\Livewire\Module\ServiceRequest;

use App\Jobs\SaveFormatsStorage;
use App\Mail\Operador\NotificationNewMail;
use Livewire\Component;

use Closure;
use Illuminate\Support\Carbon;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Components\CheckboxList;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Get;

use App\Models\ServiceRequestModel as ServiceRequest;
use App\Services\ServiceRequests;
use Filament\Forms\Components\Component as ComponentForm;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Services\CompaniesService;


class CreateServiceRequestLivewire extends Component implements Forms\Contracts\HasForms
{

    use Forms\Concerns\InteractsWithForms;

    public $is_combo_services = false;
    public $workstation = "";
    public $uniqid;
    public $address = "";
    public $city = "";
    public $financial_state_file = "";
    public $other_file = "";
    public $inspektor_file = "";
    public $knowledge_format_file = "";
    public $bank_certification_file = "";
    public $commercial_references_file = "";
    public $payment_slip_file = "";
    public $credit_application_file = "";
    public $rut_file = "";
    public $Other = "";
    public $phone_1 = "";
    public $phone_2 = "";
    public $identification_document_file = "";
    public $shareholding_composition_file = "";
    public $chamber_commerce_file = "";
    public $statement_income_file = "";
    public $counterparty = "";
    public $type_document = '';
    public $person_type = '';
    public $type_service = [];
    public $type_combo = "";
    public $name_of_the_evaluated = '';
    public $identification_number = '';
    public $customer_comment = '';
    public $formats = [];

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

    public function mount(): void
    {
        $this->uniqid = uniqid('OSR');
        $this->form->fill([]);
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
            Fieldset::make('Información')
                ->columns(2)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    Select::make('type_document')
                        ->label('Tipo de documento')
                        ->options([
                            'Cedula de Ciudadania' => 'Cedula de Ciudadania',
                            'NIT' => 'NIT',
                            'NIT Extranjero' => 'NIT Extranjero',
                            'Permiso de Permanencia' => 'Permiso de Permanencia',
                            'Personas expuestas políticamente' => 'Personas expuestas políticamente'
                        ])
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
                    ->rule(fn(Get $get) => function ($attribute, $value, $fail) use ($get) {
        if (!preg_match('/^[0-9]+$/', $value)) {
            $fail('Solo se permiten números, sin puntos ni guiones.');
            return;
        }

        if ($get('type_document') === 'NIT' && strlen($value) !== 9) {
            $fail('El NIT debe tener exactamente 9 dígitos.');
        }

        if ($get('type_document') === 'Cedula de Ciudadania' && (strlen($value) < 5 || strlen($value) > 12)) {
            $fail('La cédula debe tener entre 5 y 12 dígitos.');
        }

        if (!in_array($get('type_document'), ['NIT', 'Cedula de Ciudadania']) && strlen($value) > 50) {
            $fail('El documento no puede superar los 50 caracteres.');
        }
    })
                    ->reactive()
                    ->helperText('Ingrese solo números, sin puntos ni guiones.')
                    ->hidden(
                    fn(Get $get) =>
                         $this->validatesHidden([
                             'Debida Diligencia',
                                 ], $get)),
                    TextInput::make('name_of_the_evaluated')
                        ->label('Nombre Completo')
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
                        ->options([
                            'Natural' => 'Natural',
                            'Juridica' => 'Juridica'
                        ])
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
                        ->label('Contraparte')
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
                        ->options(
                            [
                                'Cedula de Ciudadania' => 'Cedula de Ciudadania',
                                'NIT' => 'NIT',
                                'Permiso de Permanencia' => 'Permiso de Permanencia',
                                'Personas expuestas políticamente' => 'Personas expuestas políticamente'
                            ]
                        ),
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
                            'revisor fiscal principal' => 'revisor fiscal principal',
                            'revisor fiscal suplente' => 'revisor fiscal suplente'
                        ])
                ])
                ->columns(4)
                ->createItemButtonLabel('Agregar Miembro')
                ->reorderable(false),
            Card::make()
                ->schema([
                    Fieldset::make('Documentos')
                        ->columns(3)
                        ->extraAttributes(['class' => 'bg-white'])
                        ->schema([
                            FileUpload::make('identification_document_file')
                                ->label('Documento de identidad')
                                ->disk('local')
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'identification_document_file')['required'])
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                    return (string) str(uniqid('DOC') . '.' . $file->getClientOriginalExtension())->prepend('identification_document_file-');
                                })
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'])
                                ->maxSize(20000)
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'identification_document_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'rut_file')['visible'])
                            ,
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
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'chamber_commerce_file')['required'])
                                ->maxSize(20000)
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'chamber_commerce_file')['visible'])
                            ,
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
                                ->required(fn(Get $get) => $this->getFileUploadOptions($get, 'financial_state_file')['required'])
                                ->maxSize(20000)
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'financial_state_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'shareholding_composition_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'statement_income_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'commercial_references_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'bank_certification_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'knowledge_format_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'credit_application_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'payment_slip_file')['visible'])
                            ,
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
                                ->hidden(fn(Get $get) => !$this->getFileUploadOptions($get, 'other_file')['visible'])
                            ,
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
        $files = [
            'rut_file',
            'other_file',
            'inspektor_file',
            'payment_slip_file',
            'financial_state_file',
            'chamber_commerce_file',
            'statement_income_file',
            'knowledge_format_file',
            'bank_certification_file',
            'credit_application_file',
            'commercial_references_file',
            'identification_document_file',
            'shareholding_composition_file',
        ];

        $result = [];

        foreach ($files as $file) {
            if (!empty($this->$file)) {
                $result[$file] = $this->savefile($this->$file);
            }
        }

        return $result;
    }

    public function savefile($file)
    {
        Log::info($file);
        $folderPath = 'CONSULTORES/' . $this->newServiceRequest->user->company->name . "/" . date('Y') . "/" . date('m') . "/" . $this->identification_number . "/Formatos";
        $link = ServiceRequests::uploadFile($file, $folderPath);
        return $link;
    }


    public function submit()
    {
        DB::beginTransaction();
        $this->form->getState();
        $this->save();
        $fotmatos = $this->createjson();
        $this->newServiceRequest->update(['formats' => $fotmatos]);
        Mail::queue(new NotificationNewMail($this->uniqid, $this->newServiceRequest));
        DB::commit();
        $message = "Solicitud de servicio enviada con éxito.";
        return redirect()->route('ope.service-request.index')->with('success', $message);
    }

    private function save(): void
    {

        $value = $this->type_service;
        $this->create($value);

    }


    private function create($type_service)
    {

        if ($this->counterparty != 'otros') {

            $contraparte = $this->counterparty;

        } else {
            $contraparte = $this->Other;
        }

        $this->newServiceRequest = ServiceRequest::create([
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
            'members' => $this->members
        ]);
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

    private function validatesHidden(array $types_services, Get $get, $column = "type_service")
    {
        return !in_array($get($column), $types_services);
    }

    private function validatesRequired(array $types_services, Get $get)
    {
        return in_array($get('type_service'), $types_services);
    }

    private function validateRequired($type_service, Get $get)
    {
        return in_array($type_service, $get('type_service'));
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
        return view('livewire.service-request-livewire');
    }
}
