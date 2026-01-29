<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>

    <div style="max-width: 800px; margin: 60px auto; font-family: Arial, Helvetica, sans-serif;">

        <h1>Student Records</h1>

        <div v-if="page.props.flash?.success" style="background: green; color: white; border: 1px solid #343434; padding: 10px; margin-bottom: 15px; border-radius: 10px;">

            {{ page.props.flash.success }}

        </div>

        <Link :href="route('students.create')" style="display: inline-block; padding: 10px; background: green; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 15px;">

            Add Student

        </Link>

        <table style="width: 100%; border-collapse: collapse;">

            <thead>

                <tr style="background: #f2f2f2;">

                    <th style="border: 1px solid #ddd; padding: 8px;">Student Number</th>

                    <th style="border: 1px solid #ddd; padding: 8px;">Name</th>

                    <th style="border: 1px solid #ddd; padding: 8px;">Email</th>

                    <th style="border: 1px solid #ddd; padding: 8px;">Birthdate</th>

                </tr>

            </thead>

            <tbody>

                <tr v-for="student in page.props.students" :key="student.id">

                    <td style="border: 1px solid #ddd; padding: 8px;">{{ student.student_number }}</td>

                    <td style="border: 1px solid #ddd; padding: 8px;">{{ student.first_name }} {{ student.last_name }}</td>

                    <td style="border: 1px solid #ddd; padding: 8px;">{{ student.email }}</td>

                    <td style="border: 1px solid #ddd; padding: 8px;">{{ student.birthdate }}</td>

                </tr>

                <tr v-if="page.props.students.length === 0">

                    <td colspan="4" style="text-align: center; border: 1px solid #ddd; padding: 8px;">

                        No students added yet.

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</template>