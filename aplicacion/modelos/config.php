<?php 
final class Modelos_Config extends Modelo {
	protected $_db = null;

	public function iniciarDb($db) {
    	if (!$this->_db) {
			$this->_db = $db;
        }
    }

	public function tipoCambio() {
		try {
			$fechaActual = date('Y-m-d');
	    	$sth = $this->_db->query("SELECT tipo_cambio FROM tipos_cambio WHERE fecha = CURDATE() AND tipo_cambio IS NOT NULL LIMIT 1");
	    	$tipoCambio = $sth->fetchColumn();
	    	if (empty($tipoCambio)) {
	    		$datePlus = date('Y-m-d');
           		$date = $datePlus . '/' . $datePlus;
				$token = 'dcd256707fdb6befb6b566404269d9bfe04aa8c1d70abb6ddb4534d436901881';
				$query = 'https://www.banxico.org.mx/SieAPIRest/service/v1/series/SF43718/datos/' . $date . '?token='.$token;

				$json = json_decode(file_get_contents($query), true);

				if (isset($json['bmx']['series'][0]['datos'][0]['dato'])) {
	                $tipoCambio = $json['bmx']['series'][0]['datos'][0]['dato'];

					$sth = $this->_db->prepare("INSERT INTO tipos_cambio (fecha, tipo_cambio) VALUES (?, ?)");
					$sth->bindParam(1, $fechaActual);
					$sth->bindParam(2, $tipoCambio);
					if(!$sth->execute()) throw New Exception();
				} else {
					$sth = $this->_db->query("SELECT tipo_cambio FROM tipos_cambio ORDER BY id DESC LIMIT 1");
					if(!$sth->execute()) throw New Exception();
                	$tipoCambio = $sth->fetchColumn();
				}
	    	}

			return $tipoCambio;
		} catch (Exception $e) {
			$this->mensajes[] = Modelos_Sistema::status(0, $e->getMessage());
		}
	}

	public function normalizePhoneNumber(
		string $rawInput,
		int $minDigits = 6,
		array $allowedCountryPrefixes = ['52', '1'],
		string $defaultCountryPrefix = '52'
	): string {

		$telefono = str_replace("@c.us", "", $rawInput);

		// corregir formato MX viejo: 521XXXXXXXXXX -> 52XXXXXXXXXX
		if (substr($telefono, 0, 3) === '521') {
			$telefono = '52' . substr($telefono, 3);
		}

		// dejar solo números
		$digits = preg_replace('/\D+/', '', $telefono);

		// quitar ceros iniciales
		$digits = ltrim($digits, '0');

		// si vienen solo 10 dígitos asumir MX
		if (strlen($digits) === 10) {
			$digits = $defaultCountryPrefix . $digits;
		}

		$len = strlen($digits);

		if ($len < $minDigits) {
			throw new InvalidArgumentException(
				"Número demasiado corto: tiene $len dígitos."
			);
		}

		if ($len > 15) {
			throw new InvalidArgumentException(
				"Número demasiado largo: $len dígitos (máximo E.164)."
			);
		}

		// validar prefijos permitidos
		$validPrefix = false;

		foreach ($allowedCountryPrefixes as $prefix) {
			if (strpos($digits, $prefix) === 0) {
				$validPrefix = true;
				break;
			}
		}

		if (!$validPrefix) {
			throw new InvalidArgumentException(
				"Prefijo de país no permitido."
			);
		}

		return $digits;
	}
}