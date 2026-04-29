import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
  margin-bottom: 6px;
`

export function ReferralLevelCreateModal({ showForm, closeAction, createAction }) {

    const [levelNumber, setLevelNumber] = useState(-1)

    return <Modal show={showForm} onHide={closeAction} >
        <Modal.Header closeButton>
            <Modal.Title>Добавить новый уровень</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="botName">Номер уровня</label>
                <input type="number" className="form-control" id="name" name="name"
                       value={levelNumber} onChange={e => setLevelNumber(e.target.value)} required/>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createAction(levelNumber)}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}