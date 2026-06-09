<?php
class InvestmentCalculator {
    private $initialInvestment;
    private $annualContribution;
    private $interestRate;
    private $years;

    public function __construct($initialInvestment, $annualContribution, $interestRate, $years) {
        $this->initialInvestment = floatval($initialInvestment);
        $this->annualContribution = floatval($annualContribution);
        $this->interestRate = floatval($interestRate);
        $this->years = intval($years);
    }

    public function calculateInvestmentGrowth() {
        $totalInvestment = $this->initialInvestment;
        $yearlyBreakdown = [];

        for ($year = 1; $year <= $this->years; $year++) {
            // Calculate interest for the current year
            $yearInterest = $totalInvestment * ($this->interestRate / 100);
            
            // Add annual contribution
            $totalInvestment += $yearInterest + $this->annualContribution;

            // Store yearly details
            $yearlyBreakdown[] = [
                'year' => $year,
                'beginning_balance' => $totalInvestment - $yearInterest - $this->annualContribution,
                'contribution' => $this->annualContribution,
                'interest_earned' => $yearInterest,
                'end_balance' => $totalInvestment
            ];
        }

        return [
            'total_final_value' => $totalInvestment,
            'total_contributions' => $this->initialInvestment + ($this->annualContribution * $this->years),
            'total_interest_earned' => $totalInvestment - $this->initialInvestment - ($this->annualContribution * $this->years),
            'yearly_breakdown' => $yearlyBreakdown
        ];
    }
}

// HTML Form and Result Display
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $initialInvestment = $_POST['initial_investment'] ?? 0;
    $annualContribution = $_POST['annual_contribution'] ?? 0;
    $interestRate = $_POST['interest_rate'] ?? 0;
    $years = $_POST['years'] ?? 0;

    $calculator = new InvestmentCalculator($initialInvestment, $annualContribution, $interestRate, $years);
    $results = $calculator->calculateInvestmentGrowth();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Investment Growth Calculator</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px; 
        }
        .calculator-form, .results {
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="calculator-form">
        <h1>Investment Growth Calculator</h1>
        <form method="POST" action="">
            <label>Initial Investment ($):
                <input type="number" name="initial_investment" step="0.01" min="0" required 
                       value="<?php echo isset($initialInvestment) ? $initialInvestment : ''; ?>">
            </label>
            
            <label>Annual Contribution ($):
                <input type="number" name="annual_contribution" step="0.01" min="0" required
                       value="<?php echo isset($annualContribution) ? $annualContribution : ''; ?>">
            </label>
            
            <label>Annual Interest Rate (%):
                <input type="number" name="interest_rate" step="0.01" min="0" max="100" required
                       value="<?php echo isset($interestRate) ? $interestRate : ''; ?>">
            </label>
            
            <label>Investment Duration (Years):
                <input type="number" name="years" min="1" max="100" required
                       value="<?php echo isset($years) ? $years : ''; ?>">
            </label>
            
            <input type="submit" value="Calculate Investment Growth">
        </form>
    </div>

    <?php if (isset($results)): ?>
    <div class="results">
        <h2>Investment Growth Summary</h2>
        <p>Total Final Value: $<?php echo number_format($results['total_final_value'], 2); ?></p>
        <p>Total Contributions: $<?php echo number_format($results['total_contributions'], 2); ?></p>
        <p>Total Interest Earned: $<?php echo number_format($results['total_interest_earned'], 2); ?></p>

        <h3>Yearly Breakdown</h3>
        <table>
            <thead>
                <tr>
                    <th>Year</th>
                    <th>Beginning Balance</th>
                    <th>Contribution</th>
                    <th>Interest Earned</th>
                    <th>End Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results['yearly_breakdown'] as $yearData): ?>
                <tr>
                    <td><?php echo $yearData['year']; ?></td>
                    <td>$<?php echo number_format($yearData['beginning_balance'], 2); ?></td>
                    <td>$<?php echo number_format($yearData['contribution'], 2); ?></td>
                    <td>$<?php echo number_format($yearData['interest_earned'], 2); ?></td>
                    <td>$<?php echo number_format($yearData['end_balance'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</body>
</html>