<?php

namespace App\Http\Controllers;

use App\Models\Therapist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TherapistController extends Controller
{
    public function index()
    {
        $therapists = Therapist::all();
        return view('therapists.index', compact('therapists'));
    }

    // // Adicione este método privado para converter datas
    // private function convertDateToDbFormat($dateString)
    // {
    //     // Converte de DD/MM/AAAA para YYYY-MM-DD
    //     $parts = explode('/', $dateString);
    //     if (count($parts) === 3) {
    //         return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
    //     }
    //     return null;
    // }

    // // Adicione estes métodos privados no controller
    // private function convertDateToDbFormat($dateString)
    // {
    //     if (empty($dateString)) {
    //         return null;
    //     }

    //     // Se já está no formato do banco, retorne como está
    //     if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
    //         return $dateString;
    //     }

    //     // Tenta converter de DD/MM/AAAA para YYYY-MM-DD
    //     if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dateString, $matches)) {
    //         return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
    //     }

    //     // Se não reconhecer o formato, retorna null
    //     return null;
    // }

    // private function convertDateToDisplayFormat($dateValue)
    // {
    //     if (empty($dateValue)) {
    //         return null;
    //     }

    //     // Se já é uma instância de Carbon, formata
    //     if ($dateValue instanceof \Carbon\Carbon) {
    //         return $dateValue->format('d/m/Y');
    //     }

    //     // Se é uma string no formato do banco, converte
    //     if (is_string($dateValue) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateValue, $matches)) {
    //         return $matches[3] . '/' . $matches[2] . '/' . $matches[1];
    //     }

    //     // Para qualquer outro caso, retorna o valor original
    //     return $dateValue;
    // }

    // Adicione estes métodos privados no controller
    private function convertDateToDbFormat($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        // Se já está no formato do banco, retorne como está
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
            return $dateString;
        }

        // Tenta converter de DD/MM/AAAA para YYYY-MM-DD
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dateString, $matches)) {
            return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
        }

        // Se não reconhecer o formato, retorna null
        return null;
    }

    // FUNCIONAVA private function convertDateToDisplayFormat($dateValue)
    // {
    //     if (empty($dateValue)) {
    //         return null;
    //     }

    //     // Se já é uma instância de Carbon, formata
    //     if ($dateValue instanceof \Carbon\Carbon) {
    //         return $dateValue->format('d/m/Y');
    //     }

    //     // Se é uma string no formato do banco, converte
    //     if (is_string($dateValue) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateValue, $matches)) {
    //         return $matches[3] . '/' . $matches[2] . '/' . $matches[1];
    //     }

    //     // Para qualquer outro caso, retorna o valor original
    //     return $dateValue;
    // }


    // Remova as funções convertDateToDbFormat e convertDateToDisplayFormat se existirem
    // e substitua por esta nova função
    private function parseDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        // Se já está no formato do banco (YYYY-MM-DD), retorna como está
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
            return $dateString;
        }

        // Tenta converter de DD/MM/AAAA para YYYY-MM-DD
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dateString, $matches)) {
            return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
        }

        return null;
    }


    public function create()
    {
        return view('therapists.create');
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'crp' => 'required|unique:therapists|max:20',
    //         'full_name' => 'required|max:255',
    //         'cpf' => 'required|unique:therapists|max:14',
    //         'rg' => 'required|max:20',
    //         'email' => 'required|email|unique:therapists',
    //         'password' => 'required|min:8|confirmed',
    //         'dob' => 'nullable|date_format:d/m/Y',
    //     ]);

    //     $data = $request->all();

    //     // Converter a data de nascimento para o formato do banco
    //     if ($request->dob) {
    //         $data['dob'] = \Carbon\Carbon::createFromFormat('d/m/Y', $request->dob)->format('Y-m-d');
    //     }

    //     $data['password'] = Hash::make($request->password);

    //     Therapist::create($data);

    //     return redirect()->route('therapists.index')->with('success', 'Terapeuta cadastrado com sucesso!');
    // }
    public function store(Request $request)
    {
        try {
            $request->validate([
                'crp' => 'required|unique:therapists|max:20',
                'full_name' => 'required|max:255',
                'cpf' => 'required|unique:therapists|max:14',
                'rg' => 'required|max:20',
                'email' => 'required|email|unique:therapists',
                'password' => 'required|min:8|confirmed',
                'dob' => 'nullable|regex:/^\d{2}\/\d{2}\/\d{4}$/',
            ], [
                'dob.regex' => 'A data de nascimento deve estar no formato DD/MM/AAAA',
            ]);

            $data = $request->all();

            // Converter a data de nascimento para o formato do banco
            if ($request->dob) {
                $data['dob'] = $this->convertDateToDbFormat($request->dob);
            }

            $data['password'] = Hash::make($request->password);

            Therapist::create($data);

            return redirect()->route('therapists.index')->with('success', 'Terapeuta cadastrado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erro ao cadastrar terapeuta: ' . $e->getMessage());
        }
    }



    public function show(Therapist $therapist)
    {
        return view('therapists.show', compact('therapist'));
    }

    // public function edit(Therapist $therapist)
    // {
    //     // Formatar a data para o formato brasileiro
    //     if ($therapist->dob) {
    //         $therapist->dob = $therapist->dob->format('d/m/Y');
    //     }

    //     return view('therapists.edit', compact('therapist'));
    // }

    // FUNCIONA public function edit(Therapist $therapist)
    // {
    //     // Formatar a data para o formato brasileiro apenas se for uma data válida
    //     if ($therapist->dob && $therapist->dob instanceof \Carbon\Carbon) {
    //         $therapist->dob = $therapist->dob->format('d/m/Y');
    //     } else if ($therapist->dob && is_string($therapist->dob)) {
    //         // Se for string, tentar converter para o formato brasileiro
    //         try {
    //             $date = \Carbon\Carbon::parse($therapist->dob);
    //             $therapist->dob = $date->format('d/m/Y');
    //         } catch (\Exception $e) {
    //             // Se não conseguir converter, manter o valor original
    //             $therapist->dob = $therapist->dob;
    //         }
    //     }

    //     return view('therapists.edit', compact('therapist'));
    // }


    public function edit(Therapist $therapist)
    {
        // Formatar a data para o formato brasileiro
        if ($therapist->dob) {
            // Se a data é uma string do banco, converte para Carbon primeiro
            if (is_string($therapist->dob)) {
                try {
                    $therapist->dob = \Carbon\Carbon::parse($therapist->dob);
                } catch (\Exception $e) {
                    // Se não conseguir converter, mantém o valor original
                }
            }

            // Agora formata para o formato brasileiro
            $therapist->dob = $therapist->dob->format('d/m/Y');
        }

        return view('therapists.edit', compact('therapist'));
    }



    // // Adicione este método para converter datas para exibição
    // private function convertDateToDisplayFormat($dateString)
    // {
    //     // Converte de YYYY-MM-DD para DD/MM/AAAA
    //     $parts = explode('-', $dateString);
    //     if (count($parts) === 3) {
    //         return $parts[2] . '/' . $parts[1] . '/' . $parts[0];
    //     }
    //     return $dateString;
    // }

    // public function update(Request $request, Therapist $therapist)
    // {
    //     $request->validate([
    //         'crp' => 'required|max:20|unique:therapists,crp,' . $therapist->id,
    //         'full_name' => 'required|max:255',
    //         'cpf' => 'required|max:14|unique:therapists,cpf,' . $therapist->id,
    //         'rg' => 'required|max:20',
    //         'email' => 'required|email|unique:therapists,email,' . $therapist->id,
    //         'password' => 'nullable|min:8|confirmed',
    //         'dob' => 'nullable|date_format:d/m/Y',
    //     ]);

    //     $data = $request->except('password_confirmation');

    //     // Converter a data de nascimento para o formato do banco
    //     if ($request->dob) {
    //         $data['dob'] = \Carbon\Carbon::createFromFormat('d/m/Y', $request->dob)->format('Y-m-d');
    //     }

    //     if ($request->filled('password')) {
    //         $data['password'] = Hash::make($request->password);
    //     } else {
    //         unset($data['password']);
    //     }

    //     $therapist->update($data);

    //     return redirect()->route('therapists.index')->with('success', 'Terapeuta atualizado com sucesso!');
    // }

    public function update(Request $request, Therapist $therapist)
    {
        try {
            $request->validate([
                'crp' => 'required|max:20|unique:therapists,crp,' . $therapist->id,
                'full_name' => 'required|max:255',
                'cpf' => 'required|max:14|unique:therapists,cpf,' . $therapist->id,
                'rg' => 'required|max:20',
                'email' => 'required|email|unique:therapists,email,' . $therapist->id,
                'password' => 'nullable|min:8|confirmed',
                'dob' => 'nullable|regex:/^\d{2}\/\d{2}\/\d{4}$/',
            ], [
                'dob.regex' => 'A data de nascimento deve estar no formato DD/MM/AAAA',
            ]);

            $data = $request->except('password_confirmation');

            // Converter a data de nascimento para o formato do banco
            if ($request->dob) {
                $data['dob'] = $this->convertDateToDbFormat($request->dob);
            }

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            } else {
                unset($data['password']);
            }

            $therapist->update($data);

            return redirect()->route('therapists.index')->with('success', 'Terapeuta atualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erro ao atualizar terapeuta: ' . $e->getMessage());
        }
    }


    public function destroy(Therapist $therapist)
    {
        $therapist->delete();
        return redirect()->route('therapists.index')->with('success', 'Terapeuta removido com sucesso!');
    }
}
