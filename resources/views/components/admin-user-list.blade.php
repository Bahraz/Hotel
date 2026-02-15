<?php

?>
@extends('layouts.app')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">

        <h2 class="text-3xl font-semibold text-sky-900 mb-6 text-center">
            Użytkownicy – panel administratora
        </h2>

        <div class="overflow-x-auto bg-white rounded-xl shadow">
            <table class="w-full border-collapse">
                <thead class="bg-sky-900 text-white text-sm">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Imię i nazwisko</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Rola</th>
                        <th class="px-6 py-4">Akcje</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b hover:bg-slate-50 text-center">
                            <td class="px-6 py-4">
                                {{ $user['user_id'] }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $user['first_name'] }}
                                {{ $user['surname'] }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $user['email'] }}
                            </td>

                            <td class="px-6 py-4 capitalize">
                                {{ $user['type_id'] }}
                                {{-- TODO: docelowo relacja -> $user->type->name --}}
                            </td>

                            <td class="px-6 py-4 flex gap-4 justify-center">
                                <a href="/admin/userEdit/{{ $user['user_id'] }}"
                                   class="text-sky-800 hover:underline font-medium">
                                    Edytuj
                                    {{-- TODO: przekazać ID użytkownika do widoku edycji --}}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</section>
