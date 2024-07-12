<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AgencyProfileModel>
 */
class AgencyProfileModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agn_code' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{4}'),
            'agn_name' => $this->faker->company,
            'agn_head_fname' => $this->faker->firstName,
            'agn_head_mi' => $this->faker->randomLetter,
            'agn_head_lname' => $this->faker->lastName,
            'agn_head_sfx' => $this->faker->optional()->suffix,
            'agn_cntct_fname' => $this->faker->firstName,
            'agn_cntct_mi' => $this->faker->randomLetter,
            'agn_cntct_lname' => $this->faker->lastName,
            'agn_cntct_sfx' => $this->faker->optional()->suffix,
            'agn_cntct_num' => $this->faker->phoneNumber,
            'agn_cntct_email' => $this->faker->safeEmail,
            'agn_website' => $this->faker->domainName,
            'agn_group' => $this->faker->randomElement(['CO', 'RO', 'AA']),
            'agn_isp_fname' => $this->faker->firstName,
            'agn_isp_mi' => $this->faker->randomLetter,
            'agn_isp_lname' => $this->faker->lastName,
            'agn_isp_sfx' => $this->faker->optional()->suffix,
            'agn_isp_position' => $this->faker->jobTitle,
            'agn_isp_office' => $this->faker->company,
            'agn_isp_email' => $this->faker->companyEmail,
            'agn_isp_contact' => $this->faker->phoneNumber,
            'agn_plantilla' => $this->faker->numberBetween(1, 100),
            'agn_regional' => $this->faker->numberBetween(1, 10),
            'agn_provincial' => $this->faker->numberBetween(1, 10),
            'agn_other_offices' => $this->faker->numberBetween(1, 10),
            'agn_isActive' => $this->faker->boolean(90) // 90% chance of being true/1
        ];
    }
}
