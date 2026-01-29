<script setup>
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    student_number: '',
    first_name: '',
    last_name: '',
    email: '',
    birthdate: '',
});

const submit = () => {
    form.post(route('students.store'), {

    preserveScroll: true

    },
   
);
}

</script>



    <template>

    <div style="max-width: 700px; margin: 40px auto; font-family: Arial, Helvetica, sans-serif;">

        <h2>Create Student</h2>

        <Link :href="route('students.index')" style="display: inline-block; margin-bottom: 20px;">Back to Index Page</Link>

        <form @submit.prevent="submit">

            <div style="margin-bottom: 15px;">

                <label for="student_number">Student Number</label>

                <input v-model="form.student_number" style="width: 100%; padding: 8px; box-sizing: border-box;">

                <div v-if="form.errors.student_number" style="color: red;">{{ form.errors.student_number }}</div>

            </div>

            <div style="margin-bottom: 15px;">

                <label for="first_name">First Name</label>

                <input v-model="form.first_name" style="width: 100%; padding: 8px; box-sizing: border-box;">

                <div v-if="form.errors.first_name" style="color: red;">{{ form.errors.first_name }}</div>

            </div>

            <div style="margin-bottom: 15px;">

                <label for="last_name">Last Name</label>

                <input v-model="form.last_name" style="width: 100%; padding: 8px; box-sizing: border-box;">

                <div v-if="form.errors.last_name" style="color: red;">{{ form.errors.last_name }}</div>

            </div>

            <div style="margin-bottom: 15px;">

                <label for="email">Email</label>

                <input v-model="form.email" type="email" style="width: 100%; padding: 8px; box-sizing: border-box;">

                <div v-if="form.errors.email" style="color: red;">{{ form.errors.email }}</div>

            </div>

            <div style="margin-bottom: 15px;">

                <label for="birthdate">Birthdate</label>

                <input v-model="form.birthdate" type="date" style="width: 100%; padding: 8px; box-sizing: border-box;">

                <div v-if="form.errors.birthdate" style="color: red;">{{ form.errors.birthdate }}</div>

            </div>

            <button type="submit" :disabled="form.processing" style="padding: 10px 20px; background: blue; color: white; border: none; border-radius: 5px;">Create Student</button>

        </form>

    </div>

</template>
