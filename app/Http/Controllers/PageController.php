<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PageController extends BaseController
{
    private const EMPRESAS_PROGRAMMES = ['Business English', 'Español', 'Ambos'];

    public function refundPolicy()
    {
        return $this->view('refund-policy', ['page_title' => 'Refund Policy']);
    }
    
    public function termsAndConditions()
    {
        return $this->view('terms-and-conditions', ['page_title' => 'Terms and Conditions']);
    }

    // homepage one
    public function index()
    {
        return $this->view('index', [
            'page_title' => 'Home',
        ]);
    }

    // homepage two
    public function indexTwo()
    {
        return $this->view('index', [
            'page_title' => 'Lms and University Laravel 12 Template',
        ]);
    }

    // homepage three
    public function indexThree()
    {
        return $this->view('index-three', [
            'page_title' => 'Lms and University Laravel 12 Template',
        ]);
    }

    // homepage four

    public function indexFour()
    {
        return $this->view('index-four', [
            'page_title' => 'Lms and University Laravel 12 Template',
        ]);
    }

    // homepage five
    public function indexFive()
    {
        return $this->view('index-five', [
            'page_title' => 'Lms and University Laravel 12 Template',
        ]);
    }

    // homepage school and college
    public function indexSc()
    {
        return $this->view('index-sc', [
            'page_title' => 'School and College Laravel 12 Template',
        ]);
    }

    // about school and college
    public function aboutSc()
    {
        return $this->view('about-sc', [
            'page_title' => 'School and College About Template',
        ]);
    }

    // Admission School and College
    public function admissionSc()
    {
        return $this->view('admission-sc', [
            'page_title' => 'School and College Admission Template',
        ]);
    }

    // Campus life school college
    public function campusLifeSc()
    {
        return $this->view('campus-life-sc', [
            'page_title' => 'School and College Campus Life Template',
        ]);
    }

    // campus life school and college
    public function tutionFeeSc()
    {
        return $this->view('tution-fee-sc', [
            'page_title' => 'School and College Tution Fee Template',
        ]);
    }

    // six form school and college
    public function sixFormSc()
    {
        return $this->view('six-form', [
            'page_title' => 'School and College Six Form Template',
        ]);
    }

    // single resouce school and college
    public function singleResourceSc()
    {
        return $this->view('single-resource', [
            'page_title' => 'School and College Single Resource Template',
        ]);
    }

    // senior school and college
    public function seniorSchool()
    {
        return $this->view('senior-school', [
            'page_title' => 'School and College Senior School Template',
        ]);
    }

    // primary school and college
    public function primarySchool()
    {
        return $this->view('primary-school', [
            'page_title' => 'School and College Primary School Template',
        ]);
    }

    // middle school
    public function middleSchool()
    {
        return $this->view('middle-school', [
            'page_title' => 'School and College Middle School Template',
        ]);
    }

    // About page
    public function about()
    {
        return $this->view('about', [
            'page_title' => 'About ',
        ]);
    }

    // academic area
    public function academicArea()
    {
        return $this->view('academic-area', [
            'page_title' => 'Academic Areas of study Template',
        ]);
    }

    // academic page
    public function academic()
    {
        return $this->view('academic', [
            'page_title' => 'Academic ',
        ]);
    }

    // admission page
    public function admission()
    {
        return $this->view('admission', [
            'page_title' => 'Admission ',
        ]);
    }

    // alumni page
    public function alumni()
    {
        return $this->view('alumni', [
            'page_title' => 'Alumni ',
        ]);
    }

    // athletics
    public function athletics()
    {
        return $this->view('athletics', [
            'page_title' => 'Athletics ',
        ]);
    }

    // blog details
    public function blogDetails()
    {
        return $this->view('blog-details', [
            'page_title' => 'Blog Details ',
        ]);
    }

    // blog grid
    public function blogGrid()
    {
        return $this->view('blog-grid', [
            'page_title' => 'Blog Grid ',
        ]);
    }

    // blog list
    public function blogList()
    {
        return $this->view('blog-list', [
            'page_title' => 'Blog List ',
        ]);
    }

    // blog standard
    public function blog()
    {
        return $this->view('blog', [
            'page_title' => 'Blog Standard ',
        ]);
    }

    // scholarship
    public function scholarship()
    {
        return $this->view('scholarship', [
            'page_title' => 'Scholarship ',
        ]);
    }

    // programme single
    public function programmeSingle()
    {
        return $this->view('programme-single', [
            'page_title' => 'programme Single ',
        ]);
    }

    // notice details
    public function noticeDetails()
    {
        return $this->view('notice-details', [
            'page_title' => 'Notice Details ',
        ]);
    }

    // campus life
    public function studentLife()
    {
        return $this->view('campus-life', [
            'page_title' => 'Student Life ',
        ]);
    }

    // contact
    public function contact()
    {
        return $this->view('contact', [
            'page_title' => 'Contact us ',
        ]);
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $return = redirect()->route('contact');
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:4000'],
        ]);
        if ($validator->fails()) {
            return $return->withErrors($validator)->withInput();
        }
        $data = $validator->validated();
        if (in_array(config('mail.mailers.'.config('mail.default').'.transport'), ['log', 'array'], true)) {
            return $return->withErrors(['envio' => 'No hemos podido enviar tu mensaje. Inténtalo de nuevo o llámanos.'])->withInput();
        }
        try {
            Mail::send('emails.contact-enquiry', ['enquiry' => $data], function (Message $mail) {
                $mail->to(env('CONTACT_MAIL_TO'))
                    ->cc(env('CONTACT_MAIL_CC'))
                    ->replyTo(env('CONTACT_MAIL_REPLY_TO'))
                    ->subject('New Contact Form Enquiry');
            });
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            return $return->withErrors(['envio' => 'No hemos podido enviar tu mensaje. Inténtalo de nuevo o llámanos.'])->withInput();
        }
        return $return->with('contact_status', 'We have received your message. We will get back to you shortly.');
    }

    // Department details
    public function departmentDetails()
    {
        return $this->view('department-details', [
            'page_title' => 'Department Details ',
        ]);
    }

    // event details
    public function eventDetails()
    {
        return $this->view('event-details', [
            'page_title' => 'Event Details ',
        ]);
    }

    // event
    public function event()
    {
        return $this->view('event', [
            'page_title' => 'Event ',
        ]);
    }

    // faculty details
    public function facultyDetails()
    {
        return $this->view('faculty-details', [
            'page_title' => 'Faculty Details ',
        ]);
    }

    // faculty sub details
    public function facultySubDetails()
    {
        return $this->view('faculty-sub-details', [
            'page_title' => 'Faculty Sub Details ',
        ]);
    }

    // faculty sub
    public function facultySub()
    {
        return $this->view('faculty-sub', [
            'page_title' => 'Faculty Sub ',
        ]);
    }

    // faculty
    public function ourTeam()
    {
        return $this->view('faculty', [
            'page_title' => 'Our Team',
        ]);
    }

    // tution fee
    public function tutionFee()
    {
        return $this->view('tution-fee',[
            'page_title' => 'Tution Fee ',
        ]);
    }

        // visa requirements
    public function visaRequirements()
    {
        return $this->view('visa-requirement',[
            'page_title' => 'Visa Requirements ',
        ]);
    }

        public function yourFirstWeeksInValencia()
    {
        return $this->view('your-first-weeks-in-valencia',[
            'page_title' => 'Your First Weeks in Valencia ',
        ]);
    }

        public function accommodation()
    {
        return $this->view('accommodation',[
            'page_title' => 'Accommodation ',
        ]);
    }
    
          // Diploma Spanish Language
    public function spanishYearPackages()
    {
        return $this->view('spanish-year-packages', [
            'page_title' => 'Spanish Year packages',
        ]);
    }

    public function spanishCareerProgramme()
    {
        return $this->view('spanish-career-programme', [
            'page_title' => 'Spanish & Career Programme',
        ]);
    }

    public function novusDiplomas()
    {
        return $this->view('novus-diplomas', [
            'page_title' => 'NOVUS Diplomas',
        ]);
    }

    public function diplomaSpanishLanguage()
    {
        return $this->view('diploma-in-spanish',[
            'page_title' => 'NOVUS Diploma in Spanish',
        ]);
    }

    public function empresas()
    {
        return $this->view('empresas',[
            'page_title' => 'Formación en idiomas para empresas (FUNDAE)',
            'empresasProgrammes' => self::EMPRESAS_PROGRAMMES,
        ]);
    }

    public function enquireEmpresas(Request $request): RedirectResponse
    {
        $fields = [
            'empresa' => 'Empresa',
            'nombre' => 'Nombre',
            'cargo' => 'Cargo',
            'email' => 'Email',
            'telefono' => 'Teléfono',
            'empleados' => 'Nº de empleados',
            'programa' => 'Programa de interés',
            'mensaje' => 'Mensaje',
        ];
        $returnToForm = redirect()->route('empresas')->withFragment('prueba-de-nivel');
        $validator = Validator::make($request->all(), [
            'empresa' => ['required', 'string', 'max:150'],
            'nombre' => ['required', 'string', 'max:150'],
            'cargo' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'telefono' => ['required', 'string', 'max:40'],
            'empleados' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'programa' => ['required', Rule::in(self::EMPRESAS_PROGRAMMES)],
            'mensaje' => ['nullable', 'string', 'max:3000'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'email' => 'Introduce una dirección de correo electrónico válida.',
            'integer' => 'Introduce un número entero.',
            'min.numeric' => 'Introduce un número mayor o igual que :min.',
            'max.numeric' => 'Introduce un número menor o igual que :max.',
            'max.string' => 'Introduce como máximo :max caracteres.',
            'string' => 'Introduce un texto válido.',
            'in' => 'Selecciona un programa de la lista.',
        ]);

        if ($validator->fails()) {
            return $returnToForm->withErrors($validator)->withInput();
        }

        $mailFailure = 'No hemos podido enviar tu solicitud. Inténtalo de nuevo o llámanos.';
        $mailer = config('mail.default');
        if (in_array(config("mail.mailers.{$mailer}.transport"), ['log', 'array'], true)) {
            return $returnToForm->withErrors(['envio' => $mailFailure])->withInput();
        }

        $data = $validator->validated();
        try {
            Mail::send('emails.empresas-enquiry', ['enquiry' => $data], function (Message $message) use ($data) {
                $message->to(env('EMPRESAS_MAIL_TO'))
                    ->cc(env('EMPRESAS_MAIL_CC'))
                    ->replyTo($data['email'])
                    ->subject('Solicitud de prueba de nivel para empresas');
            });
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return $returnToForm->withErrors(['envio' => $mailFailure])->withInput();
        }

        return $returnToForm->with('empresas_status', 'Hemos recibido tu solicitud. Nos pondremos en contacto contigo.');
    }

    public function paternaLanguageCourses(Request $request, string $audience)
    {
        $page = config("paterna.pages.$audience");
        $tracking = array_filter($request->only(config('paterna.utm_fields')), fn ($value) => is_string($value) && strlen($value) <= 255 && $value !== '');
        $tracking['utm_campaign'] ??= 'paterna-'.$audience;

        return $this->view('paterna-language-courses', [
            'page_title' => $page['title'],
            'pageLanguage' => $page['language'],
            'page' => $page,
            'tracking' => $tracking,
            'audience' => $audience,
        ]);
    }

    public function cursosEnPaterna()
    {
        return $this->view('cursos-en-paterna',[
            'page_title' => 'Cursos de idiomas en Paterna',
            'pageLanguage' => 'es',
        ]);
    }

          // Business English Course
    public function businessEnglishCourse()
    {
        return $this->view('business-english-course',[
            'page_title' => 'Business English Course ',
        ]);
    }

          // General English Course
    public function generalEnglishCourse()
    {
        return $this->view('general-english-course',[
            'page_title' => 'General English Course ',
        ]);
    }

              // General English Course
    public function universityPathway()
    {
        return $this->view('university-pathway',[
            'page_title' => 'Bachelors Degree Pathway',
        ]);
    }


}
