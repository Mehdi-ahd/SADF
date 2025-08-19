<?php

    namespace App\Http\Controllers;
    
    use App\Models\ConnectionHistory;
    use Illuminate\Http\Request;
    
    use App\Models\User;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Cache;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\View\View;
    use Illuminate\Support\Facades\Mail;
    use App\Mail\CodeVerificationMail;
    use App\Models\ParentModel;
    use App\Models\Student;
    use Illuminate\Support\Facades\Http;
    use Illuminate\Support\Facades\Log;
    use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
    use Twilio\Http\CurlClient;
    use Twilio\Rest\Client;
    
    use Twilio\Http\GuzzleClient;
    use GuzzleHttp\Client as HttpClient;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Str;

    class UserController extends Controller
    {
        
        public function index() 
        {
            return view('index');
        }
    
        public function showRegisterForm() 
        {
            if(Auth::check()) {
                return redirect()->route("dashboard")->with("error", "Veuillez vous déconnecter pour éffectuer une inscription");
            }
            return view("register");
        }

        public function showLoginForm() 
        {
            if(Auth::check()) {
                return redirect()->route("dashboard")->with("error", "Vous etes deja connecté");
            }
            return view("login");
        }
        
        public function showLogoutButton() 
        {
            return view("logout");
        }

        public function showUpdateForm() 
        {
            if(Auth::check()) {
                return view("update");
            }
            return redirect()->route("login_form")->with("error", "Veuillez connecter pour accéder à cette page");
        }
    
        public function dashboard() 
        {
            if(Auth::check()) {
                $user = Auth::user(); 
                return view("dashboard", ["user" => $user]);
            }
            return redirect()->route("login_form")->with("error", "Veuillez vous connecter pour avoir acces a cette page");
            
        }
    
        public function logout() 
        {
            Auth::logout();
            return redirect()->route("login");
        }
    
        public function RegisterProcess(Request $request) 
        {
            
            if(User::where("email", $request->input("email"))->exists()) {
                return redirect()->route("register_form")->with("error","Email deja utilisé");
            }
            if($request->input("password") === $request->input("confirmedpassword")) {
                $user = User::create([
                    "lastname" => trim($request->input("lastname")),
                    "firstname" => trim($request->input("firstname")),
                    "email" => trim($request->input("email")),
                    "password" =>Hash::make(trim($request->input("password"))) ,
                    "phone" => trim($request->input("phone"))
                ]);
                return redirect()->route("login_form")->with("success", "Inscription Reussie");   
            }
            return redirect()->route("register_form")->with("error","Les mots de passe ne correspondent pas");
        }
    
        public function showVerificationForm() 
        {
            return view("verification");
        }
    
        public function verification_process(Request $request) 
        {
            $verif_code = Cache::get('verification_code_' . session('verification_user_id'));
            if((int)$verif_code === (int)$request->code) {
                Cache::forget('verification_code_' . session('verification_user_id'));
                $user = User::find(session('verification_user_id'));
                ConnectionHistory::create([
                    "user_id" => $user->id,
                    "method" => session("verification_method")
                ]);
                Auth::login($user);
                return redirect()->route("dashboard")->with("success", "Connexion Reussie!");
            }
            return redirect()->route("verification_form")->with("error", "Le code est expiré ou incorrect. Veuiilez reesayer."); 
        }
        
        
        public function LoginProcess(Request $request) 
        {
            $user = User::where("email", $request->input("email"))->first();
            if ($user) {
                if (Hash::check(trim($request->input("password")), $user->password)) {
                    session([
                        "verification_user_id" => $user->id,
                        "verification_method" => $request->input("verification_method")
                    ]);
        
                    Cache::put('verification_code_' . $user->id, rand(100000, 999999), now()->addMinutes(10));
                    $cache = Cache::get('verification_code_' . session('verification_user_id'));
        
                    #return redirect()->route("sendcode");
                    return redirect()->route("verification_form")->with("success", $cache);
                }
                return redirect()->route("login_form")->with("error", "Mot de passe incorrect");
            }
            return redirect()->route("login_form")->with("error", "Email introuvable");
        }
    
    
        public function sendCode(Request $request)
        {
            $user = User::find(session('verification_user_id'));
            $userEmail = $user->email;
            $phone = $user->phone;
            $code = Cache::get('verification_code_' . session('verification_user_id'));
            $method = session('verification_method');
            if($method === "email") {
                try{
                    Mail::to($userEmail)->send(new CodeVerificationMail($code));
        
                    return redirect() -> route("verification_form")->with('message', 'Le code a été envoyé par email. Verifiez dans votre boite principale ou vos spam.');
                    
                } catch(TransportExceptionInterface $e) {
                    return redirect() -> route("login_form") -> with("error", "Impossible d'envoyer le mail. Vérifiez votre connexion internet.");
                } catch(\Exception $e) {
                    Log::error("Erreur d'envoi de mail" . $e->getMessage());
                    return redirect() -> route("login_form") -> with("error", "Une erreur est survenue lors de l'envoi du mail.");
                }
            } elseif($method === "whatsapp") {
                $sid = env('TWILIO_SID');
                $token = env('TWILIO_AUTH_TOKEN');
                $from = env('TWILIO_WHATSAPP_FROM'); // Numéro de la sandbox Twilio
                $to = 'whatsapp:+229' . $phone ;
                $message = "Votre code est le" . " " . $code;

                $guzzle = new HttpClient([
                    'verify' => false, // TEMPORAIRE, seulement en local
                ]);
    
                // Injecte le Guzzle client dans Twilio
                $httpClient = new GuzzleClient($guzzle);
                $twilio = new Client($sid, $token, null, null, $httpClient);

                try {
                    $message = $twilio->messages->create(
                        $to, // Ex: whatsapp:+229xxxxxxxx
                        [
                            'from' => $from,
                            'body' => $message
                        ]
                    );

                    return redirect() -> route("verification_form")->with('message', 'Le code a été envoyé par Whatsapp. Verifiez dans votre boite principale ou vos spam.');
                } catch(TransportExceptionInterface $e) {
                    return redirect() -> route("login_form") -> with("error", "Impossible d'envoyer le message. Vérifiez votre connexion internet.");
                } catch(\Exception $e) {
                    Log::error("Erreur d'envoi de mail" . $e->getMessage());
                    return redirect() -> route("login_form") -> with("error", "Une erreur est survenue lors de l'envoi du message.");
                }
            }
        }
            
            
        

        public function updateprocess(Request $request) 
        {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $lastname = trim($request->input("lastname"));
            $firstname = trim($request->input("firstname"));
            $email = trim($request->input("email"));
            $phone = trim($request->input("phone"));
            
            if($user->lastname != $lastname || $user->firstname != $firstname || $user->email != $email || $user->phone != $phone) {
                /** @var \App\Models\User $user */
                $user = Auth::user();

                $user->update([
                    'lastname' => $lastname,
                    'firstname' => $firstname,
                    'email' => $email,
                    'phone' => $phone,
                ]);
                return redirect() -> route("dashboard") -> with("success", "Données mises à jour");
                
            }
            return redirect()->route("dashboard") -> with("error", "Aucune donnée modifiée");   
        }
    
        public function history() {
            if(Auth::check()){
                $user = User::with(["ConnectionHistory"])->find(Auth::id());
                return view("history", compact("user"));
            }
            return redirect()->route("login_form")->with("error", "Vous devez etre connecté pour consulter votre historique");
    
        }
    
        public function student_register(Request $request) {
            $student = Student::create([
                "lastname" => $request->lastname,
                "firstname" => $request->firstname,
                "sex" => $request->sex,
                "birthday" => $request->birthday,
            ]);
            $father = ParentModel::create([
                "lastname" => $request->fatherlastname,
                "firstname" => $request->fatherfirstname,
                "sex" => "M",
                "birthday" => $request->fatherbirthday,
                "phone" => $request->fatherphone,
                "email" => $request->fatheremail,
            ]);
            $mother = ParentModel::create([
                "lastname" => $request->motherlastname,
                "firstname" => $request->motherfirstname,
                "sex" => "F",
                "birthday" => $request->motherbirthday,
                "phone" => $request->motherphone,
                "email" => $request->motheremail,
            ]);
        }
        
        public function work() {
            $readmePath = base_path("README.md");
            if(!File::exists($readmePath)) {
                abort(404, "README non trouvé");
            }
            $content = File::get($readmePath);
            $htmlContent = Str::markdown($content);
            return view("readme", compact("htmlContent"));
        }
    
    }
    
