<?php
class BankAccount {
    private $balance = 1000;
    public function deposit($amount) {
        $this->balance += $amount;
    }
    public function withdraw($amount) {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Insufficient balance!\n";
        }
    }
    public function getBalance() {
        return $this->balance;
    }
}
$acc = new BankAccount();
$acc->deposit(500);
$acc->withdraw(200);
echo "Current balance: " . $acc->getBalance();
?>